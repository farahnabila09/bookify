<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingExpired;
use App\Notifications\BookingStatusUpdated;
use App\Notifications\BookingSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Black-box functional system tests for the test cases TC-UAT-01 to TC-UAT-16
 * in the BOOKIFY User Acceptance Testing pack. Each test drives the app through
 * HTTP requests, as a user would, and checks the visible result and saved state.
 *
 * The clock is fixed at Monday 1 March 2027, 8:00 AM (Malaysia time).
 */
class UatFunctionalTest extends TestCase
{
    use RefreshDatabase;

    private const BOOKING_DATE = '2027-03-03';

    private User $admin;

    private User $studentA;

    private User $studentB;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->admin = User::factory()->admin()->create();
        $this->studentA = User::factory()->create(['name' => 'Pelajar A']);
        $this->studentB = User::factory()->create(['name' => 'Pelajar B']);

        // "Facility F": open 8:00 AM - 6:00 PM with a 1:00 PM lunch break (the defaults)
        $this->facility = Facility::factory()->create(['name' => 'Bilik Seminar F']);
    }

    /**
     * Submits a booking request for Facility F as the given student.
     *
     * @param  array<string, string>  $overrides
     */
    private function requestBooking(User $student, array $overrides = [], ?Facility $facility = null): TestResponse
    {
        $facility ??= $this->facility;

        return $this->actingAs($student)
            ->from(route('bookings.create', $facility))
            ->post(route('bookings.store', $facility), [
                'booking_date' => self::BOOKING_DATE,
                'start_time' => '10:00',
                'end_time' => '11:00',
                'purpose' => 'Group discussion',
                ...$overrides,
            ]);
    }

    /**
     * A pending request by the given student, created through the booking form.
     */
    private function pendingBookingFor(User $student, string $start = '10:00', string $end = '11:00'): Booking
    {
        $this->requestBooking($student, ['start_time' => $start, 'end_time' => $end])->assertRedirect(route('home'));

        return Booking::query()->where('user_id', $student->id)->latest('id')->firstOrFail();
    }

    public function test_tc_uat_01_student_registers_with_upsi_email_and_logs_in(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'Pelajar Baru',
            'email' => 'd20231000001@siswa.upsi.edu.my',
            'password' => 'Bookify2027',
            'password_confirmation' => 'Bookify2027',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Account registered successfully. Please log in.');

        $this->assertDatabaseHas('users', ['email' => 'd20231000001@siswa.upsi.edu.my', 'name' => 'PELAJAR BARU', 'role' => 'student']);

        $this->post(route('login.submit'), [
            'email' => 'd20231000001@siswa.upsi.edu.my',
            'password' => 'Bookify2027',
        ])->assertRedirect();

        $this->assertAuthenticated();
    }

    public function test_tc_uat_02_registration_with_non_upsi_email_is_refused(): void
    {
        $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Pelajar A',
            'email' => 'pelajar.a@gmail.com',
            'password' => 'Bookify2027',
            'password_confirmation' => 'Bookify2027',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email' => 'Please use your UPSI student email (ending with @siswa.upsi.edu.my).']);

        $this->assertDatabaseMissing('users', ['email' => 'pelajar.a@gmail.com']);
    }

    public function test_tc_uat_03_student_views_facility_details_and_schedule(): void
    {
        $this->actingAs($this->studentA)
            ->get(route('facilities.show', $this->facility))
            ->assertOk()
            ->assertSee('Bilik Seminar F')
            ->assertSee('Booking hours');

        $schedule = $this->actingAs($this->studentA)
            ->getJson(route('facilities.schedule', $this->facility))
            ->assertOk()
            ->json();

        $this->assertCount(2, $schedule['days']);
        $this->assertStringStartsWith('Today', $schedule['days'][0]['weekday']);
        $this->assertStringStartsWith('Tomorrow', $schedule['days'][1]['weekday']);
        $this->assertContains('break', array_column($schedule['days'][1]['slots'], 'state'));
        $this->assertContains('free', array_column($schedule['days'][1]['slots'], 'state'));
    }

    public function test_tc_uat_04_student_requests_a_free_facility(): void
    {
        $this->requestBooking($this->studentA)
            ->assertRedirect(route('home'))
            ->assertSessionHas('booking_submitted');

        $booking = Booking::query()->sole();

        $this->assertSame('pending', $booking->status);
        $this->assertSame('BKF-'.str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT), $booking->reference());

        $this->actingAs($this->studentA)->get(route('bookings.index'))->assertSee('Bilik Seminar F');
        Notification::assertSentTo($this->studentA, BookingSubmitted::class);
    }

    public function test_tc_uat_05_booking_over_the_lunch_break_is_refused(): void
    {
        $startTimes = $this->facility->bookingStartTimes();

        $this->assertContains('12:00', $startTimes);
        $this->assertNotContains('13:00', $startTimes);

        $this->actingAs($this->studentA)
            ->get(route('bookings.create', $this->facility))
            ->assertOk()
            ->assertSee('Lunch break 1:00 PM – 2:00 PM');

        $this->requestBooking($this->studentA, ['start_time' => '13:00', 'end_time' => '14:00'])
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_06_booking_less_than_12_hours_ahead_is_refused(): void
    {
        $this->requestBooking($this->studentA, ['booking_date' => '2027-03-01', 'start_time' => '15:00', 'end_time' => '16:00'])
            ->assertSessionHasErrors(['start_time' => 'Bookings must be made at least 12 hours before the start time.']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_07_booking_on_a_closed_day_or_holiday_is_refused(): void
    {
        // Wednesday 3 March 2027 is a holiday; Friday is closed every week
        $this->facility->update(['closed_weekdays' => [5]]);
        $this->facility->holidays()->create(['starts_on' => self::BOOKING_DATE, 'ends_on' => self::BOOKING_DATE, 'reason' => 'Cuti Umum']);

        $this->requestBooking($this->studentA)->assertSessionHasErrors('booking_date');
        $this->requestBooking($this->studentA, ['booking_date' => '2027-03-05'])->assertSessionHasErrors('booking_date');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_08_second_student_cannot_book_the_same_facility_and_time(): void
    {
        $this->pendingBookingFor($this->studentA);

        $this->requestBooking($this->studentB)
            ->assertSessionHasErrors(['start_time' => 'This facility already has a booking during the selected time. Please choose another time.']);

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_tc_uat_09_student_cannot_hold_two_bookings_at_the_same_time(): void
    {
        $this->pendingBookingFor($this->studentA);
        $otherFacility = Facility::factory()->create(['name' => 'Bilik Seminar G']);

        $this->requestBooking($this->studentA, [], $otherFacility)
            ->assertSessionHasErrors('booking_clash');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_tc_uat_10_admin_approves_a_request_and_student_gets_a_proof_slip(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved', 'key_collection' => 'Pejabat Fakulti, Aras 1'])
            ->assertRedirect();

        $this->assertSame('approved', $booking->fresh()->status);
        Notification::assertSentTo($this->studentA, BookingStatusUpdated::class);

        $this->actingAs($this->studentA)
            ->get(route('bookings.proof', $booking))
            ->assertOk()
            ->assertSee($booking->reference());
    }

    public function test_tc_uat_11_admin_must_give_a_reason_to_reject_and_the_slot_is_freed(): void
    {
        $booking = $this->pendingBookingFor($this->studentB);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected'])
            ->assertSessionHasErrors(['rejection_reason' => 'Please choose why this booking is rejected.']);

        $this->assertSame('pending', $booking->fresh()->status);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Under maintenance'])
            ->assertRedirect();

        $this->assertSame('rejected', $booking->fresh()->status);
        Notification::assertSentTo($this->studentB, BookingStatusUpdated::class);

        $this->requestBooking($this->studentA)->assertRedirect(route('home'));
        $this->assertSame(1, Booking::query()->where('status', 'pending')->count());
    }

    public function test_tc_uat_12_rejecting_with_other_needs_a_note_for_the_student(): void
    {
        $booking = $this->pendingBookingFor($this->studentB);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Other'])
            ->assertSessionHasErrors(['rejection_note' => 'Please write a note to the student when the reason is "Other".']);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'rejected', 'rejection_reason' => 'Other', 'rejection_note' => 'Room used for exam'])
            ->assertRedirect();

        $this->assertSame('rejected', $booking->fresh()->status);

        $this->actingAs($this->studentB)->get(route('bookings.index'))->assertSee('Room used for exam');
    }

    public function test_tc_uat_13_undecided_request_expires_and_can_no_longer_be_decided(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->travelTo($booking->decisionDeadline()->addMinute());
        $this->artisan('bookings:process-pending')->assertSuccessful();

        $this->assertSame('expired', $booking->fresh()->status);
        Notification::assertSentTo($this->studentA, BookingExpired::class);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame('expired', $booking->fresh()->status);
    }

    public function test_tc_uat_14_student_cancels_an_approved_booking_and_the_slot_is_freed(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);
        $booking->update(['status' => 'approved']);

        $this->actingAs($this->studentA)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'My schedule changed'])
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame('My schedule changed', $booking->cancellation_reason);

        $this->requestBooking($this->studentB)->assertRedirect(route('home'));
    }

    public function test_tc_uat_15_student_cannot_open_admin_pages(): void
    {
        $this->actingAs($this->studentA)->get(route('admin.bookings'))->assertForbidden();
        $this->actingAs($this->studentA)->get(route('admin.facilities.index'))->assertForbidden();
    }

    public function test_tc_uat_16_student_cannot_open_another_students_proof_slip(): void
    {
        $booking = $this->pendingBookingFor($this->studentB);
        $booking->update(['status' => 'approved']);

        $this->actingAs($this->studentA)
            ->get(route('bookings.proof', $booking))
            ->assertForbidden()
            ->assertDontSee($booking->reference());
    }
}
