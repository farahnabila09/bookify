<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingCancelled;
use App\Notifications\StudentCancelledBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingCancellationTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->student = User::factory()->create();
        $this->facility = Facility::create([
            'name' => 'Gelanggang Badminton',
            'category' => 'Sports',
            'location' => 'Kampus Sultan Azlan Shah',
            'capacity' => 20,
            'is_available' => true,
        ]);
    }

    private function bookingFor(User $owner, string $status = 'pending', string $date = '2027-03-01', string $start = '22:00'): Booking
    {
        return Booking::create([
            'user_id' => $owner->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $owner->name,
            'requester_email' => $owner->email,
            'booking_date' => $date,
            'start_time' => $start,
            'end_time' => '23:00',
            'purpose' => 'Practice',
            'status' => $status,
        ]);
    }

    /**
     * @return array{reason: string, details?: string, cancel_booking_id?: int}
     */
    private function reason(string $reason = 'My schedule changed', ?string $details = null): array
    {
        return array_filter(['reason' => $reason, 'details' => $details]);
    }

    public function test_student_can_cancel_their_pending_booking(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason())
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertTrue($booking->cancelled_at->eq(now()));
        Notification::assertSentTo($this->student, BookingCancelled::class);
    }

    public function test_student_can_cancel_their_approved_booking_and_the_slot_is_released(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');
        $this->assertFalse($this->facility->isFreeAt('2027-03-01', '22:00', '23:00'));

        $this->actingAs($this->student)->patch(route('bookings.cancel', $booking), $this->reason());

        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertTrue($this->facility->isFreeAt('2027-03-01', '22:00', '23:00'));
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_student_cannot_cancel_someone_elses_booking(): void
    {
        $booking = $this->bookingFor(User::factory()->create(), 'approved');

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason())
            ->assertForbidden();

        $this->assertSame('approved', $booking->fresh()->status);
        Notification::assertNothingSent();
    }

    public function test_booking_cannot_be_cancelled_once_it_has_started(): void
    {
        $booking = $this->bookingFor($this->student, 'approved');
        $this->travelTo(Carbon::parse('2027-03-01 22:00:00'));

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason())
            ->assertSessionHasErrors(['cancel' => 'This booking has already started, so it can no longer be cancelled.']);

        $this->assertSame('approved', $booking->fresh()->status);
    }

    public function test_rejected_expired_and_cancelled_bookings_cannot_be_cancelled(): void
    {
        foreach (['rejected', 'expired', 'cancelled'] as $status) {
            $booking = $this->bookingFor($this->student, $status, '2027-03-0'.(['rejected' => 4, 'expired' => 5, 'cancelled' => 6][$status]));

            $this->actingAs($this->student)
                ->patch(route('bookings.cancel', $booking), $this->reason())
                ->assertSessionHasErrors('cancel');

            $this->assertSame($status, $booking->fresh()->status);
        }

        Notification::assertNothingSent();
    }

    public function test_guest_cannot_cancel_a_booking(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->patch(route('bookings.cancel', $booking), $this->reason())->assertRedirect(route('login'));
        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_cancel_button_is_shown_only_for_bookings_that_can_be_cancelled(): void
    {
        $this->bookingFor($this->student, 'approved', '2027-03-04');
        $this->bookingFor($this->student, 'rejected', '2027-03-05');

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Cancel booking')
            ->assertSee('Confirmed.')
            ->assertSee('Not approved.');

        Booking::where('status', 'approved')->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertDontSee('Cancel booking')
            ->assertSee('Cancelled by you');
    }

    public function test_pending_booking_explains_it_is_not_confirmed_and_shows_the_deadline(): void
    {
        $this->bookingFor($this->student, 'pending', '2027-03-05', '09:00');

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertSee('Not confirmed yet.')
            ->assertSee('Tue, 02 Mar 2027, 8:00 AM')
            ->assertSee('the request expires');
    }

    public function test_a_reason_is_required_to_cancel(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->actingAs($this->student)
            ->from(route('bookings.index'))
            ->patch(route('bookings.cancel', $booking), [])
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHasErrorsIn('cancel', ['reason' => 'Please choose a reason for cancelling.']);

        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_reason_must_be_one_of_the_listed_options(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'Something made up'])
            ->assertSessionHasErrorsIn('cancel', 'reason');

        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_other_reason_needs_details(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'Other'])
            ->assertSessionHasErrorsIn('cancel', ['details' => 'Please tell us the reason for cancelling.']);

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason('Other', 'Our club advisor is unavailable'));

        $this->assertSame('Our club advisor is unavailable', $booking->fresh()->cancellation_reason);
    }

    public function test_reason_and_details_are_saved_and_shown_to_student_admin_and_in_the_email(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = $this->bookingFor($this->student, 'approved');

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason('I booked the wrong date or time', 'Should be next week'));

        $expected = 'I booked the wrong date or time – Should be next week';
        $this->assertSame($expected, $booking->fresh()->cancellation_reason);

        $this->actingAs($this->student)->get(route('bookings.index'))->assertSee('Reason: '.$expected);
        $this->actingAs($admin)->get(route('admin.bookings'))->assertSee('Reason: '.$expected);

        Notification::assertSentTo($this->student, BookingCancelled::class, function (BookingCancelled $notification) use ($expected) {
            return in_array('Reason: '.$expected, $notification->toMail($this->student)->introLines, true);
        });
    }

    public function test_cancel_pop_up_lists_the_reasons_and_reopens_after_a_validation_error(): void
    {
        $booking = $this->bookingFor($this->student);

        $this->actingAs($this->student)
            ->get(route('bookings.index'))
            ->assertSee('Cancel this booking?')
            ->assertSee('The event was cancelled or postponed')
            ->assertSee('data-cancel-booking="'.$booking->id.'"', false);

        $this->actingAs($this->student)
            ->from(route('bookings.index'))
            ->followingRedirects()
            ->patch(route('bookings.cancel', $booking), ['reason' => 'Other', 'cancel_booking_id' => $booking->id])
            ->assertSee('data-reopen="'.$booking->id.'"', false)
            ->assertSee('Please tell us the reason for cancelling.');
    }

    public function test_admins_are_emailed_with_the_reason_when_a_student_cancels(): void
    {
        $admins = User::factory()->admin()->count(2)->create();
        $booking = $this->bookingFor($this->student, 'approved');

        $this->actingAs($this->student)
            ->patch(route('bookings.cancel', $booking), $this->reason('The event was cancelled or postponed', 'Speaker is ill'));

        foreach ($admins as $admin) {
            Notification::assertSentTo($admin, StudentCancelledBooking::class, function (StudentCancelledBooking $notification) use ($admin) {
                $mail = $notification->toMail($admin);

                return $mail->subject === 'Booking cancelled by student: Gelanggang Badminton'
                    && in_array('Reason: The event was cancelled or postponed – Speaker is ill', $mail->introLines, true)
                    && $mail->actionUrl === route('admin.bookings');
            });
        }

        Notification::assertNotSentTo($this->student, StudentCancelledBooking::class);
    }

    public function test_admins_are_not_emailed_when_cancelling_is_refused(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = $this->bookingFor(User::factory()->create());

        $this->actingAs($this->student)->patch(route('bookings.cancel', $booking), $this->reason());

        Notification::assertNotSentTo($admin, StudentCancelledBooking::class);
    }
}
