<?php

namespace Tests\Feature;

use App\Enums\Language;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class BookingRejectionReasonTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create();
        $this->booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => Facility::factory()->create(['name' => 'Bilik Seminar 2'])->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Group discussion',
            'status' => 'pending',
        ]);
    }

    /**
     * @param  array<string, string>  $data
     */
    private function reject(array $data): TestResponse
    {
        return $this->actingAs($this->admin)
            ->from(route('admin.bookings'))
            ->patch(route('admin.bookings.update', $this->booking), ['status' => 'rejected', ...$data]);
    }

    public function test_admin_rejects_with_a_reason_and_a_note(): void
    {
        $this->reject([
            'rejection_reason' => 'Facility needed for an official event',
            'rejection_note' => 'Bilik Seminar 3 is free at the same time.',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.bookings'));

        $booking = $this->booking->fresh();
        $this->assertSame('rejected', $booking->status);
        $this->assertSame('Facility needed for an official event', $booking->rejection_reason);
        $this->assertSame('Bilik Seminar 3 is free at the same time.', $booking->rejection_note);
    }

    public function test_a_reason_is_required_to_reject(): void
    {
        $this->reject([])->assertSessionHasErrors('rejection_reason');
        $this->reject(['rejection_reason' => 'Because I said so'])->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_other_needs_a_note(): void
    {
        $this->reject(['rejection_reason' => 'Other', 'rejection_note' => ' '])->assertSessionHasErrors('rejection_note');
        $this->assertSame('pending', $this->booking->fresh()->status);

        $this->reject(['rejection_reason' => 'Other', 'rejection_note' => 'Room is being repainted.'])->assertSessionHasNoErrors();
        $this->assertSame('rejected', $this->booking->fresh()->status);
    }

    public function test_approving_needs_no_reason(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $this->booking), ['status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $this->booking->fresh()->status);
        $this->assertNull($this->booking->fresh()->rejection_reason);
    }

    public function test_admin_dashboard_asks_to_confirm_before_approving(): void
    {
        $this->actingAs($this->admin)->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('id="approveModal"', false)
            ->assertSee('Approve this booking?')
            ->assertSee('data-approve-form', false)
            ->assertSee('data-approve-summary="'.e($this->student->name).' · Bilik Seminar 2', false);
    }

    public function test_student_sees_the_reason_in_my_bookings_and_email(): void
    {
        $this->reject(['rejection_reason' => 'Under maintenance', 'rejection_note' => 'Air-conditioning repair.']);

        Notification::assertSentTo($this->student, BookingStatusUpdated::class, function (BookingStatusUpdated $notification): bool {
            $lines = $notification->toMail($this->student)->introLines;

            return in_array('Reason: Under maintenance.', $lines, true)
                && in_array('Note from the admin: Air-conditioning repair.', $lines, true);
        });

        $this->actingAs($this->student)->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Reason: Under maintenance')
            ->assertSee('Air-conditioning repair.');

        $this->student->update(['language' => Language::Malay]);

        $this->actingAs($this->student->fresh())->get(route('bookings.index'))
            ->assertSee('Sebab: Dalam penyelenggaraan');
    }

    public function test_admin_dashboard_has_the_reject_pop_up_and_shows_the_reason(): void
    {
        $this->actingAs($this->admin)->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('id="rejectModal"', false)
            ->assertSee('Facility needed for an official event')
            ->assertSee('data-reject-booking="'.$this->booking->id.'"', false);

        $this->reject(['rejection_reason' => 'Under maintenance']);

        $this->actingAs($this->admin)->get(route('admin.bookings'))
            ->assertSee('Reason: Under maintenance');
    }
}
