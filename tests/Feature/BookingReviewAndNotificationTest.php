<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class BookingReviewAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create();
        $this->facility = Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'is_available' => true,
        ]);
    }

    private function bookingSubmittedHoursAgo(int $hoursAgo, string $purpose = 'Study group', string $status = 'pending'): Booking
    {
        $booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => $purpose,
            'status' => $status,
        ]);

        $booking->forceFill(['created_at' => now()->subHours($hoursAgo)])->save();

        return $booking;
    }

    public function test_student_sees_submitted_pop_up_after_booking(): void
    {
        $this->actingAs($this->student)
            ->followingRedirects()
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => now()->addDays(3)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '10:00',
                'purpose' => 'Study group',
            ])
            ->assertOk()
            ->assertSee('Booking Submitted Successfully!')
            ->assertSee('less than 24 hours')
            ->assertDontSee('not confirmed until an admin approves it');
    }

    public function test_pop_up_is_not_shown_on_a_normal_homepage_visit(): void
    {
        $this->actingAs($this->student)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Booking Submitted Successfully!');
    }

    public function test_review_deadline_flags(): void
    {
        $fresh = $this->bookingSubmittedHoursAgo(1);
        $warning = $this->bookingSubmittedHoursAgo(13);
        $urgent = $this->bookingSubmittedHoursAgo(21);
        $overdue = $this->bookingSubmittedHoursAgo(30);
        $processed = $this->bookingSubmittedHoursAgo(30, status: 'approved');

        $this->assertFalse($fresh->isReviewWarning());
        $this->assertFalse($fresh->isReviewUrgent());
        $this->assertFalse($fresh->isReviewOverdue());
        $this->assertTrue($warning->isReviewWarning());
        $this->assertFalse($warning->isReviewUrgent());
        $this->assertTrue($urgent->isReviewUrgent());
        $this->assertFalse($urgent->isReviewWarning());
        $this->assertFalse($urgent->isReviewOverdue());
        $this->assertTrue($overdue->isReviewOverdue());
        $this->assertFalse($overdue->isReviewUrgent());
        $this->assertFalse($processed->isReviewOverdue());
    }

    public function test_admin_dashboard_lists_nearest_deadline_first_and_highlights_urgent(): void
    {
        $this->bookingSubmittedHoursAgo(1, 'Approved talk', 'approved');
        $this->bookingSubmittedHoursAgo(2, 'New pending');
        $this->bookingSubmittedHoursAgo(13, 'Halfway pending');
        $this->bookingSubmittedHoursAgo(21, 'Urgent pending');

        $this->actingAs($this->admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('about to expire')
            ->assertSee('more than half')
            ->assertSee('Pending for 21 hours')
            ->assertSeeInOrder(['Urgent pending', 'Halfway pending', 'New pending', 'Approved talk']);
    }

    public function test_admin_dashboard_expires_overdue_requests_instead_of_offering_a_decision(): void
    {
        $overdue = $this->bookingSubmittedHoursAgo(30, 'Overdue pending');

        $this->actingAs($this->admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('no decision was made in time');

        $this->assertSame('expired', $overdue->fresh()->status);
    }

    public function test_student_is_emailed_when_booking_is_approved(): void
    {
        Notification::fake();
        $booking = $this->bookingSubmittedHoursAgo(1);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHas('success', fn (string $message) => str_contains($message, 'notified by email'));

        Notification::assertSentTo(
            $this->student,
            BookingStatusUpdated::class,
            fn (BookingStatusUpdated $notification) => $notification->booking->is($booking)
                && $notification->toMail($this->student)->subject === 'Your booking has been approved'
        );
    }

    public function test_student_is_emailed_when_booking_is_rejected(): void
    {
        Notification::fake();
        $booking = $this->bookingSubmittedHoursAgo(1);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Under maintenance']);

        Notification::assertSentTo(
            $this->student,
            BookingStatusUpdated::class,
            fn (BookingStatusUpdated $notification) => $notification->toMail($this->student)->subject === 'Your booking was not approved'
        );
    }

    public function test_decision_is_saved_even_if_email_fails(): void
    {
        Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP down'));
        $booking = $this->bookingSubmittedHoursAgo(1);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertRedirect(route('admin.bookings'))
            ->assertSessionHas('success', fn (string $message) => str_contains($message, 'could not be sent'));

        $this->assertSame('approved', $booking->fresh()->status);
    }
}
