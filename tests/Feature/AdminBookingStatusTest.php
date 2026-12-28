<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->facility = Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'is_available' => true,
        ]);
    }

    private function booking(string $start, string $end, string $status = 'pending'): Booking
    {
        $student = User::factory()->create();

        return Booking::create([
            'user_id' => $student->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => $start,
            'end_time' => $end,
            'purpose' => 'Study group',
            'status' => $status,
        ]);
    }

    public function test_admin_can_reject_a_pending_booking(): void
    {
        $booking = $this->booking('09:00', '10:00');

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Under maintenance'])
            ->assertRedirect(route('admin.bookings'))
            ->assertSessionHas('success');

        $this->assertSame('rejected', $booking->fresh()->status);
    }

    public function test_already_processed_booking_cannot_be_changed(): void
    {
        $booking = $this->booking('09:00', '10:00', 'approved');

        $this->actingAs($this->admin)
            ->from(route('admin.bookings'))
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Under maintenance'])
            ->assertRedirect(route('admin.bookings'))
            ->assertSessionHasErrors('status');

        $this->assertSame('approved', $booking->fresh()->status);
    }

    public function test_cannot_approve_a_booking_that_overlaps_an_approved_one(): void
    {
        $this->booking('09:00', '11:00', 'approved');
        $conflicting = $this->booking('10:00', '12:00');

        $this->actingAs($this->admin)
            ->from(route('admin.bookings'))
            ->patch(route('admin.bookings.update', $conflicting), ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $conflicting->fresh()->status);
    }

    public function test_can_approve_when_overlapping_booking_was_rejected(): void
    {
        $this->booking('09:00', '11:00', 'rejected');
        $booking = $this->booking('10:00', '12:00');

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $booking->fresh()->status);
    }

    public function test_back_to_back_bookings_do_not_conflict(): void
    {
        $this->booking('09:00', '10:00', 'approved');
        $booking = $this->booking('10:00', '11:00');

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $booking->fresh()->status);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $booking = $this->booking('09:00', '10:00');

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'pending'])
            ->assertSessionHasErrors('status');
    }

    public function test_validation_error_is_shown_on_admin_page(): void
    {
        $booking = $this->booking('09:00', '10:00', 'approved');

        $this->actingAs($this->admin)
            ->from(route('admin.bookings'))
            ->followingRedirects()
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Under maintenance'])
            ->assertOk()
            ->assertSee('This booking has already been processed');
    }
}
