<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingCancelled;
use App\Notifications\BookingExpired;
use App\Notifications\BookingSubmitted;
use App\Notifications\NewBookingRequest;
use App\Notifications\PendingBookingReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingEmailTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create(['name' => 'Aina Student']);
        $this->facility = Facility::create([
            'name' => 'Dewan Kuliah 1',
            'category' => 'Lecture Hall',
            'location' => 'Kampus Sultan Azlan Shah',
            'capacity' => 200,
            'is_available' => true,
        ]);
    }

    private function submitBooking(): void
    {
        $this->actingAs($this->student)
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => '2027-03-05',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'Club meeting',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_submitting_emails_the_student_and_the_admins(): void
    {
        Notification::fake();

        $this->submitBooking();

        Notification::assertSentTo($this->student, BookingSubmitted::class, function (BookingSubmitted $notification) {
            $mail = $notification->toMail($this->student);
            $text = implode(' ', $mail->introLines);

            return $mail->subject === 'We received your booking request'
                && str_contains($text, 'NOT confirmed yet')
                && str_contains($text, 'Tue, 02 Mar 2027, 8:00 AM')
                && str_contains($text, 'expires');
        });

        Notification::assertSentTo($this->admin, NewBookingRequest::class, function (NewBookingRequest $notification) {
            return str_contains($notification->toMail($this->admin)->subject, 'Dewan Kuliah 1');
        });

        Notification::assertNotSentTo($this->student, NewBookingRequest::class);
    }

    public function test_reminder_expiry_and_cancellation_emails_have_clear_subjects(): void
    {
        $booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => '2027-03-05',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Club meeting',
            'status' => 'pending',
        ]);

        $this->assertStringStartsWith('Reminder:', (new PendingBookingReminder($booking))->toMail($this->admin)->subject);
        $this->assertStringStartsWith('URGENT:', (new PendingBookingReminder($booking, urgent: true))->toMail($this->admin)->subject);
        $this->assertSame('Your booking request has expired', (new BookingExpired($booking))->toMail($this->student)->subject);
        $this->assertSame('Your booking has been cancelled', (new BookingCancelled($booking))->toMail($this->student)->subject);
    }

    public function test_booking_is_saved_even_if_the_emails_cannot_be_sent(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);

        $this->submitBooking();

        $this->assertSame('pending', Booking::sole()->status);
    }

    public function test_emails_are_written_to_the_log_with_the_log_mailer(): void
    {
        $logFile = storage_path('logs/mail-test-'.uniqid().'.log');

        config([
            'logging.channels.mail_test' => ['driver' => 'single', 'path' => $logFile],
            'mail.default' => 'log',
            'mail.mailers.log.channel' => 'mail_test',
        ]);

        try {
            $this->submitBooking();

            $this->travelTo(Carbon::parse('2027-03-01 20:00:00'));
            $this->artisan('bookings:process-pending');
            $this->travelTo(Carbon::parse('2027-03-02 08:00:00'));
            $this->artisan('bookings:process-pending');

            $log = File::get($logFile);

            $this->assertStringContainsString('Subject: We received your booking request', $log);
            $this->assertStringContainsString('Subject: New booking request: Dewan Kuliah 1', $log);
            $this->assertStringContainsString('Subject: Reminder: booking request waiting for review', $log);
            $this->assertStringContainsString('Subject: Your booking request has expired', $log);
            $this->assertStringContainsString('To: '.$this->student->email, $log);
            $this->assertStringContainsString('To: '.$this->admin->email, $log);
        } finally {
            File::delete($logFile);
        }
    }
}
