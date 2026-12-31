<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingCancelledFacilityRemoved;
use App\Notifications\BookingExpired;
use App\Notifications\BookingStatusUpdated;
use App\Notifications\BookingSubmitted;
use App\Notifications\PendingBookingReminder;
use App\Notifications\StudentCancelledBooking;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Black-box functional system tests for the test cases TC-UAT-01 to TC-UAT-51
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

    /**
     * The admin's "Add facility" form with a bookable seminar room.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function facilityForm(array $overrides = []): array
    {
        return [
            'name' => 'Bilik Seminar H',
            'category' => 'Seminar Room',
            'location' => 'Kampus Sultan Azlan Shah',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => '1',
            'capacity' => 30,
            'description' => 'Bilik seminar baharu.',
            'is_available' => '1',
            ...$overrides,
        ];
    }

    public function test_tc_uat_17_registration_with_an_email_already_registered_is_refused(): void
    {
        User::factory()->create(['email' => 'd20231000003@siswa.upsi.edu.my']);

        $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Pelajar C',
            'email' => 'd20231000003@siswa.upsi.edu.my',
            'password' => 'Bookify2027',
            'password_confirmation' => 'Bookify2027',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email' => 'This email is already registered. Please log in instead.']);

        $this->assertSame(1, User::query()->where('email', 'd20231000003@siswa.upsi.edu.my')->count());
    }

    public function test_tc_uat_18_registration_with_a_short_or_unmatched_password_is_refused(): void
    {
        $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Pelajar C',
            'email' => 'd20231000002@siswa.upsi.edu.my',
            'password' => 'abc123',
            'password_confirmation' => 'abc123',
        ])->assertSessionHasErrors('password');

        $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Pelajar C',
            'email' => 'd20231000002@siswa.upsi.edu.my',
            'password' => 'Bookify2027',
            'password_confirmation' => 'Bookify2028',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'd20231000002@siswa.upsi.edu.my']);
    }

    public function test_tc_uat_19_login_with_a_wrong_password_is_refused(): void
    {
        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $this->studentA->email,
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata laluan tidak sah.']);

        $this->assertGuest();
    }

    public function test_tc_uat_20_guest_who_presses_book_logs_in_and_returns_to_the_booking_form(): void
    {
        $this->get(route('bookings.create', $this->facility))->assertRedirect(route('login'));

        $this->post(route('login.submit'), ['email' => $this->studentA->email, 'password' => 'password'])
            ->assertRedirect(route('bookings.create', $this->facility));

        $this->assertAuthenticatedAs($this->studentA);
    }

    public function test_tc_uat_21_logging_out_closes_the_session(): void
    {
        $this->actingAs($this->studentA)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
    }

    public function test_tc_uat_22_forgot_password_emails_a_reset_link(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Send reset link');

        $this->post(route('password.email'), ['email' => $this->studentA->email])
            ->assertSessionHas('status', 'If that email is registered, a password reset link has been sent. Please check your inbox.');

        Notification::assertSentTo($this->studentA, ResetPassword::class);
    }

    public function test_tc_uat_23_student_resets_the_password_and_logs_in_with_the_new_one(): void
    {
        $token = Password::createToken($this->studentA);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $this->studentA->email,
            'password' => 'NewPassword2027',
            'password_confirmation' => 'NewPassword2027',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been reset. Please log in with your new password.');

        $this->post(route('login.submit'), ['email' => $this->studentA->email, 'password' => 'NewPassword2027'])->assertRedirect();
        $this->assertAuthenticatedAs($this->studentA);
    }

    public function test_tc_uat_24_student_updates_the_name_on_the_profile(): void
    {
        $this->actingAs($this->studentA)->get(route('profile.edit'))->assertOk()->assertSee($this->studentA->email);

        $this->actingAs($this->studentA)
            ->patch(route('profile.update'), ['name' => 'Pelajar A Baharu'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('profile_status');

        $this->assertSame('PELAJAR A BAHARU', $this->studentA->fresh()->name);
    }

    public function test_tc_uat_25_student_changes_the_password_only_with_the_right_current_password(): void
    {
        $this->actingAs($this->studentA)
            ->put(route('profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'NewPassword2027',
                'password_confirmation' => 'NewPassword2027',
            ])
            ->assertSessionHasErrorsIn('password', ['current_password' => 'Your current password is incorrect.']);

        $this->assertTrue(Hash::check('password', $this->studentA->fresh()->password));

        $this->actingAs($this->studentA)
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPassword2027',
                'password_confirmation' => 'NewPassword2027',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('password_status');

        $this->assertTrue(Hash::check('NewPassword2027', $this->studentA->fresh()->password));
    }

    public function test_tc_uat_26_student_switches_to_dark_mode_and_malay(): void
    {
        $this->actingAs($this->studentA)->patch(route('profile.theme'), ['theme' => 'dark'])->assertRedirect(route('profile.edit'));
        $this->actingAs($this->studentA)->patch(route('profile.language'), ['language' => 'ms'])->assertRedirect(route('profile.edit'));

        $student = $this->studentA->fresh();
        $this->assertSame('dark', $student->theme->value);
        $this->assertSame('ms', $student->language->value);
    }

    public function test_tc_uat_27_booking_a_date_in_the_past_is_refused(): void
    {
        $this->requestBooking($this->studentA, ['booking_date' => '2027-02-26'])
            ->assertSessionHasErrors('booking_date');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_28_end_time_before_the_start_time_is_refused(): void
    {
        $this->requestBooking($this->studentA, ['start_time' => '11:00', 'end_time' => '10:00'])
            ->assertSessionHasErrors('end_time');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_29_booking_without_a_purpose_is_refused(): void
    {
        $this->requestBooking($this->studentA, ['purpose' => ''])
            ->assertSessionHasErrors('purpose');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_30_booking_outside_the_booking_hours_is_refused(): void
    {
        $this->requestBooking($this->studentA, ['start_time' => '07:00', 'end_time' => '08:00'])
            ->assertSessionHasErrors('start_time');
        $this->requestBooking($this->studentA, ['start_time' => '18:00', 'end_time' => '19:00'])
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 0);

        $this->requestBooking($this->studentA, ['start_time' => '17:00', 'end_time' => '18:00'])->assertRedirect(route('home'));
    }

    public function test_tc_uat_31_facility_marked_unavailable_cannot_be_booked(): void
    {
        $this->facility->update(['is_available' => false]);

        $this->requestBooking($this->studentA)
            ->assertSessionHasErrors(['facility' => 'This facility is currently unavailable.']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_32_walk_in_space_is_listed_but_needs_no_booking(): void
    {
        $lounge = Facility::factory()->walkIn()->create(['name' => 'Ruang Belajar Terbuka']);

        $this->actingAs($this->studentA)->get(route('facilities.walk-in'))->assertOk()->assertSee('Ruang Belajar Terbuka');
        $this->actingAs($this->studentA)->get(route('bookings.create', $lounge))->assertNotFound();
        $this->requestBooking($this->studentA, [], $lounge)->assertNotFound();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_33_cancelling_with_other_needs_the_reason_written(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->studentA)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'Other'])
            ->assertSessionHasErrorsIn('cancel', ['details' => 'Please tell us the reason for cancelling.']);

        $this->assertSame('pending', $booking->fresh()->status);

        $this->actingAs($this->studentA)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'Other', 'details' => 'Club meeting moved online'])
            ->assertRedirect(route('bookings.index'));

        $this->assertSame('Club meeting moved online', $booking->fresh()->cancellation_reason);
    }

    public function test_tc_uat_34_student_cannot_cancel_another_students_booking(): void
    {
        $booking = $this->pendingBookingFor($this->studentB);

        $this->actingAs($this->studentA)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'My schedule changed'])
            ->assertForbidden();

        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_tc_uat_35_admin_adds_a_facility_that_students_can_book(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->facilityForm())
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success', 'Facility "Bilik Seminar H" has been added.');

        $facility = Facility::query()->where('name', 'Bilik Seminar H')->sole();

        $this->flushSession();
        $this->actingAs($this->studentA)->get(route('home'))->assertSee('Bilik Seminar H');
        $this->requestBooking($this->studentA, [], $facility)->assertRedirect(route('home'));
    }

    public function test_tc_uat_36_facility_name_already_used_on_the_same_campus_is_refused(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.facilities.create'))
            ->post(route('admin.facilities.store'), $this->facilityForm(['name' => 'Bilik Seminar F']))
            ->assertSessionHasErrors(['name' => 'A facility with this name already exists on this campus.']);

        $this->assertSame(1, Facility::query()->where('name', 'Bilik Seminar F')->count());
    }

    public function test_tc_uat_37_admin_changes_the_booking_hours_and_the_booking_form_follows(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $this->facility), $this->facilityForm([
                'name' => 'Bilik Seminar F',
                'booking_opens_hour' => '9',
                'booking_closes_hour' => '22',
                'has_lunch_break' => '0',
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $startTimes = $this->facility->fresh()->bookingStartTimes();
        $this->assertNotContains('08:00', $startTimes);
        $this->assertContains('13:00', $startTimes);
        $this->assertContains('21:00', $startTimes);

        $this->requestBooking($this->studentA, ['start_time' => '08:00', 'end_time' => '09:00'])->assertSessionHasErrors('start_time');
        $this->requestBooking($this->studentA, ['start_time' => '20:00', 'end_time' => '22:00'])->assertRedirect(route('home'));
    }

    public function test_tc_uat_38_deleting_a_facility_cancels_its_bookings_and_emails_the_students(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);
        Facility::factory()->create(['name' => 'Bilik Seminar G']);

        $this->actingAs($this->admin)
            ->get(route('admin.facilities.delete', $this->facility))
            ->assertOk()
            ->assertSee('Bilik Seminar G');

        $this->actingAs($this->admin)
            ->delete(route('admin.facilities.destroy', $this->facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertSoftDeleted($this->facility);
        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame(Booking::FACILITY_REMOVED_REASON, $booking->cancellation_reason);
        Notification::assertSentTo($this->studentA, BookingCancelledFacilityRemoved::class);
    }

    public function test_tc_uat_39_admin_views_booking_statistics_and_registered_users(): void
    {
        $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->admin)
            ->get(route('admin.statistics'))
            ->assertOk()
            ->assertSee('Most Booked Facilities')
            ->assertSee('Bilik Seminar F');

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Registered Users')
            ->assertSee($this->studentA->email)
            ->assertSee($this->studentB->email);
    }

    public function test_tc_uat_40_admin_cannot_make_a_booking(): void
    {
        $this->actingAs($this->admin)
            ->get(route('bookings.create', $this->facility))
            ->assertRedirect(route('admin.bookings'));

        $this->requestBooking($this->admin)->assertRedirect(route('admin.bookings'));

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_tc_uat_41_student_uploads_a_profile_photo(): void
    {
        Storage::fake('public');

        $this->actingAs($this->studentA)
            ->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('me.jpg')])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('photo_status', 'Your profile photo has been updated.');

        $student = $this->studentA->fresh();
        Storage::disk('public')->assertExists($student->avatar);
        $this->actingAs($student)->get(route('home'))->assertSee($student->avatar_url);
    }

    public function test_tc_uat_42_student_removes_the_profile_photo(): void
    {
        Storage::fake('public');
        $this->actingAs($this->studentA)->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('me.jpg')]);
        $path = $this->studentA->fresh()->avatar;

        $this->actingAs($this->studentA)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('photo_status', 'Your profile photo has been removed.');

        Storage::disk('public')->assertMissing($path);
        $this->assertNull($this->studentA->fresh()->avatar);
    }

    public function test_tc_uat_43_my_bookings_status_boxes_filter_the_list(): void
    {
        $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->studentA)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('data-filter="all"', false)
            ->assertSee('data-heading="Pending requests"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('Bilik Seminar F');
    }

    public function test_tc_uat_44_admin_adds_facility_photos_shown_as_a_slideshow(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $this->facility), $this->facilityForm([
                'name' => 'Bilik Seminar F',
                'image' => UploadedFile::fake()->image('main.jpg'),
                'photos' => [
                    UploadedFile::fake()->image('one.jpg'),
                    UploadedFile::fake()->image('two.jpg'),
                    UploadedFile::fake()->image('three.jpg'),
                ],
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $facility = $this->facility->fresh();
        $this->assertCount(4, $facility->galleryUrls());

        $page = $this->actingAs($this->studentA)->get(route('facilities.show', $facility))->assertOk();
        foreach ($facility->galleryUrls() as $url) {
            $page->assertSee($url);
        }
    }

    public function test_tc_uat_45_admin_sets_a_holiday_and_closed_day_that_students_see(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $this->facility), $this->facilityForm([
                'name' => 'Bilik Seminar F',
                'closed_weekdays' => ['5'],
                'new_holiday' => ['starts_on' => self::BOOKING_DATE, 'ends_on' => '', 'reason' => 'Cuti Umum'],
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $this->actingAs($this->studentA)
            ->get(route('facilities.show', $this->facility))
            ->assertSee('Every Friday')
            ->assertSee('Cuti Umum');

        $this->requestBooking($this->studentA)->assertSessionHasErrors('booking_date');
        $this->requestBooking($this->studentA, ['booking_date' => '2027-03-04'])->assertRedirect(route('home'));
    }

    public function test_tc_uat_46_admin_dashboard_status_boxes_filter_the_bookings(): void
    {
        $this->pendingBookingFor($this->studentA);
        $this->pendingBookingFor($this->studentB, '14:00', '15:00')->update(['status' => 'approved']);

        $html = $this->actingAs($this->admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('aria-label="Filter bookings by status"', false)
            ->assertSee('id="bookingCount" data-total="2"', false)
            ->getContent();

        foreach (['all', 'pending', 'approved', 'rejected', 'expired', 'cancelled'] as $status) {
            $this->assertStringContainsString('data-filter="'.$status.'"', $html);
        }
    }

    public function test_tc_uat_47_key_collection_note_reaches_the_student_and_proof_slip(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->admin)
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved', 'key_collection' => 'Pejabat Fakulti, Aras 1'])
            ->assertRedirect();

        $this->actingAs($this->studentA)
            ->get(route('bookings.index'))
            ->assertSee('Collect the key')
            ->assertSee('Pejabat Fakulti, Aras 1');

        $this->actingAs($this->studentA)
            ->get(route('bookings.proof', $booking))
            ->assertOk()
            ->assertSee('Pejabat Fakulti, Aras 1');
    }

    public function test_tc_uat_48_admin_is_alerted_and_reminded_about_pending_requests(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->admin)->getJson(route('admin.pending-count'))->assertExactJson(['count' => 1]);

        $this->travelTo($booking->reminderDueAt());
        $this->artisan('bookings:process-pending')->assertSuccessful();
        Notification::assertSentTo($this->admin, PendingBookingReminder::class, fn (PendingBookingReminder $reminder) => ! $reminder->urgent);

        $this->travelTo($booking->urgentReminderDueAt());
        $this->artisan('bookings:process-pending')->assertSuccessful();
        Notification::assertSentTo($this->admin, PendingBookingReminder::class, fn (PendingBookingReminder $reminder) => $reminder->urgent);

        Notification::assertSentToTimes($this->admin, PendingBookingReminder::class, 2);
        Notification::assertNotSentTo($this->studentA, PendingBookingReminder::class);
    }

    public function test_tc_uat_49_admin_is_emailed_when_a_student_cancels(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);

        $this->actingAs($this->studentA)
            ->patch(route('bookings.cancel', $booking), ['reason' => 'I found another venue'])
            ->assertRedirect(route('bookings.index'));

        Notification::assertSentTo($this->admin, StudentCancelledBooking::class);
        Notification::assertNotSentTo($this->studentA, StudentCancelledBooking::class);
    }

    public function test_tc_uat_50_admin_cannot_decide_a_booking_the_student_cancelled(): void
    {
        $booking = $this->pendingBookingFor($this->studentA);
        $this->actingAs($this->studentA)->patch(route('bookings.cancel', $booking), ['reason' => 'My schedule changed']);

        $this->actingAs($this->admin)
            ->from(route('admin.bookings'))
            ->patch(route('admin.bookings.update', $booking), ['status' => 'approved'])
            ->assertSessionHasErrors(['status' => 'The student cancelled this booking, so it can no longer be approved or rejected.']);

        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_tc_uat_51_walk_in_spaces_show_whether_they_are_open_now(): void
    {
        Facility::factory()->walkIn()->create(['name' => 'Ruang Belajar Terbuka', 'opens_at' => '09:00', 'closes_at' => '22:00']);

        $this->travelTo(Carbon::parse('2027-03-01 10:00:00'));
        $this->actingAs($this->studentA)->get(route('facilities.walk-in'))->assertSee('Open · until 10:00 PM');

        $this->travelTo(Carbon::parse('2027-03-01 07:30:00'));
        $this->actingAs($this->studentA)->get(route('facilities.walk-in'))->assertSee('Closed · opens 9:00 AM');
    }
}
