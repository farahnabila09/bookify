<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingExpired;
use App\Notifications\PendingBookingReminder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingDeadlineTest extends TestCase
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
        $this->student = User::factory()->create();
        $this->facility = Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus Sultan Azlan Shah',
            'capacity' => 40,
            'is_available' => true,
            // Open in the evening so the 12-hour rule can be tested at night
            'booking_closes_hour' => 22,
        ]);
    }

    /**
     * A pending request submitted now, for the given start date and time.
     */
    private function pendingBooking(string $date = '2027-03-05', string $start = '09:00', string $end = '10:00'): Booking
    {
        return Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'purpose' => 'Study group',
            'status' => 'pending',
        ]);
    }

    public function test_deadline_is_24_hours_after_submission_when_the_booking_starts_later(): void
    {
        $booking = $this->pendingBooking('2027-03-05');

        $this->assertTrue($booking->decisionDeadline()->eq(Carbon::parse('2027-03-02 08:00:00')));
        $this->assertTrue($booking->reminderDueAt()->eq(Carbon::parse('2027-03-01 20:00:00')));
        $this->assertTrue($booking->urgentReminderDueAt()->eq(Carbon::parse('2027-03-02 04:00:00')));
    }

    public function test_deadline_is_the_start_time_when_the_booking_starts_within_24_hours(): void
    {
        // Starts 14 hours after submission: the admin has 14 hours, not 24
        $booking = $this->pendingBooking('2027-03-01', '22:00', '23:00');

        $this->assertTrue($booking->decisionDeadline()->eq(Carbon::parse('2027-03-01 22:00:00')));
        $this->assertTrue($booking->reminderDueAt()->eq(Carbon::parse('2027-03-01 15:00:00')));
        $this->assertTrue($booking->urgentReminderDueAt()->eq(Carbon::parse('2027-03-01 19:40:00')));
    }

    public function test_booking_less_than_12_hours_before_the_start_is_refused(): void
    {
        $this->actingAs($this->student)
            ->from(route('bookings.create', $this->facility))
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => '2027-03-01',
                'start_time' => '19:00',
                'end_time' => '20:00',
                'purpose' => 'Last minute',
            ])
            ->assertRedirect(route('bookings.create', $this->facility))
            ->assertSessionHasErrors(['start_time' => 'Bookings must be made at least 12 hours before the start time.']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_exactly_12_hours_ahead_is_accepted(): void
    {
        Notification::fake();

        $this->actingAs($this->student)
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => '2027-03-01',
                'start_time' => '20:00',
                'end_time' => '21:00',
                'purpose' => 'Evening practice',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();

        $this->assertSame('pending', Booking::sole()->status);
    }

    public function test_halfway_and_urgent_reminders_are_each_sent_once(): void
    {
        Notification::fake();
        $booking = $this->pendingBooking();

        $this->travelTo(Carbon::parse('2027-03-01 19:55:00'));
        $this->artisan('bookings:process-pending')->assertSuccessful();
        Notification::assertNothingSent();

        $this->travelTo(Carbon::parse('2027-03-01 20:00:00'));
        $this->artisan('bookings:process-pending');
        $this->travelTo(Carbon::parse('2027-03-01 20:05:00'));
        $this->artisan('bookings:process-pending');

        Notification::assertSentToTimes($this->admin, PendingBookingReminder::class, 1);
        Notification::assertSentTo($this->admin, PendingBookingReminder::class, fn (PendingBookingReminder $reminder) => ! $reminder->urgent);
        $this->assertNotNull($booking->fresh()->reminder_sent_at);

        $this->travelTo(Carbon::parse('2027-03-02 04:00:00'));
        $this->artisan('bookings:process-pending');
        $this->travelTo(Carbon::parse('2027-03-02 04:05:00'));
        $this->artisan('bookings:process-pending');

        Notification::assertSentToTimes($this->admin, PendingBookingReminder::class, 2);
        Notification::assertSentTo($this->admin, PendingBookingReminder::class, fn (PendingBookingReminder $reminder) => $reminder->urgent);
        $this->assertNotNull($booking->fresh()->urgent_reminder_sent_at);
        Notification::assertNotSentTo($this->student, PendingBookingReminder::class);
    }

    public function test_a_late_halfway_reminder_is_skipped_once_the_urgent_one_is_due(): void
    {
        Notification::fake();
        $this->pendingBooking();

        // The scheduler was not running until after the urgent point
        $this->travelTo(Carbon::parse('2027-03-02 05:00:00'));
        $this->artisan('bookings:process-pending');
        $this->artisan('bookings:process-pending');

        Notification::assertSentToTimes($this->admin, PendingBookingReminder::class, 1);
        Notification::assertSentTo($this->admin, PendingBookingReminder::class, fn (PendingBookingReminder $reminder) => $reminder->urgent);
    }

    public function test_pending_booking_expires_at_the_deadline_and_the_student_is_emailed_once(): void
    {
        Notification::fake();
        $booking = $this->pendingBooking();

        $this->travelTo(Carbon::parse('2027-03-02 07:59:00'));
        $this->artisan('bookings:process-pending');
        $this->assertSame('pending', $booking->fresh()->status);

        $this->travelTo(Carbon::parse('2027-03-02 08:00:00'));
        $this->artisan('bookings:process-pending')->expectsOutputToContain('Expired: 1');
        $this->artisan('bookings:process-pending')->expectsOutputToContain('Expired: 0');

        $booking->refresh();
        $this->assertSame('expired', $booking->status);
        $this->assertTrue($booking->expired_at->eq(Carbon::parse('2027-03-02 08:00:00')));
        Notification::assertSentToTimes($this->student, BookingExpired::class, 1);
    }

    public function test_decided_bookings_are_not_expired_or_reminded(): void
    {
        Notification::fake();
        $approved = tap($this->pendingBooking())->update(['status' => 'approved']);

        $this->travelTo(Carbon::parse('2027-03-03 08:00:00'));
        $this->artisan('bookings:process-pending');

        $this->assertSame('approved', $approved->fresh()->status);
        Notification::assertNothingSent();
    }

    public function test_overdue_bookings_are_expired_when_the_student_opens_my_bookings(): void
    {
        Notification::fake();
        $booking = $this->pendingBooking();
        $this->travelTo(Carbon::parse('2027-03-02 09:00:00'));

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Expired – not confirmed.');

        $this->assertSame('expired', $booking->fresh()->status);
        Notification::assertSentTo($this->student, BookingExpired::class);
    }

    public function test_admin_cannot_approve_a_request_whose_deadline_has_passed(): void
    {
        Notification::fake();
        $booking = $this->pendingBooking();
        $this->travelTo(Carbon::parse('2027-03-02 08:30:00'));

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame('expired', $booking->fresh()->status);
    }

    public function test_admin_cannot_approve_or_reject_expired_or_cancelled_bookings(): void
    {
        $expired = tap($this->pendingBooking('2027-03-05'))->update(['status' => 'expired', 'expired_at' => now()]);
        $cancelled = tap($this->pendingBooking('2027-03-06'))->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        foreach ([$expired, $cancelled] as $booking) {
            foreach (['approved', 'rejected'] as $decision) {
                $this->actingAs($this->admin)
                    ->patch(route('admin.bookings.update', $booking), ['status' => $decision, 'rejection_reason' => 'Under maintenance'])
                    ->assertSessionHasErrors('status');

                $this->assertStringContainsString('can no longer be approved or rejected', session('errors')->first('status'));
            }
        }

        $this->assertSame('expired', $expired->fresh()->status);
        $this->assertSame('cancelled', $cancelled->fresh()->status);

        $this->actingAs($this->admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertDontSee('name="status" value="approved"', false);
    }

    public function test_expired_and_cancelled_bookings_free_the_time_slot(): void
    {
        Notification::fake();
        $this->pendingBooking('2027-03-05')->update(['status' => 'expired']);
        $this->pendingBooking('2027-03-05', '10:00', '11:00')->update(['status' => 'cancelled']);

        $this->assertTrue($this->facility->isFreeAt('2027-03-05', '09:00', '11:00'));

        $this->actingAs($this->student)
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => '2027-03-05',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'New request in the released slot',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Booking::where('status', 'pending')->count());
    }

    public function test_expired_and_cancelled_bookings_are_not_counted_in_statistics(): void
    {
        $this->pendingBooking('2027-03-05')->update(['status' => 'approved']);
        $this->pendingBooking('2027-03-06')->update(['status' => 'expired']);
        $this->pendingBooking('2027-03-07')->update(['status' => 'cancelled']);

        $this->actingAs($this->admin)
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('1 approved · 0 pending');
    }

    public function test_the_check_is_scheduled_every_five_minutes(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($event) => str_contains($event->command ?? '', 'bookings:process-pending'));

        $this->assertNotNull($event);
        $this->assertSame('*/5 * * * *', $event->expression);
        $this->assertTrue($event->withoutOverlapping);
    }
}
