<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FacilityScheduleTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private Facility $facility;

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 1 March 2027, 08:00 Malaysia time
        Carbon::setTestNow(Carbon::parse('2027-03-01 08:00'));

        $this->student = User::factory()->create();
        $this->facility = Facility::factory()->create(['name' => 'Bilik Seminar A']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function booking(User $user, string $date, string $start, string $end, string $status = 'pending'): Booking
    {
        return Booking::create([
            'user_id' => $user->id,
            'facility_id' => $this->facility->id,
            'requester_name' => $user->name,
            'requester_email' => $user->email,
            'booking_date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'purpose' => 'Study group',
            'status' => $status,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function statesOn(string $date, array $json): array
    {
        $day = collect($json['days'])->firstWhere('date', $date);

        return collect($day['slots'])->mapWithKeys(fn (array $slot) => [$slot['start'] => $slot['state']])->all();
    }

    public function test_booking_form_has_a_view_schedule_button(): void
    {
        $this->actingAs($this->student)
            ->get(route('bookings.create', $this->facility))
            ->assertOk()
            ->assertSee('id="scheduleOpen"', false)
            ->assertSee('View schedule')
            ->assertSee('data-url="'.route('facilities.schedule', $this->facility).'"', false);
    }

    public function test_schedule_shows_taken_free_break_and_too_soon_slots(): void
    {
        $other = User::factory()->create(['name' => 'Someone Else']);
        $this->booking($other, '2027-03-03', '09:00', '11:00', 'approved');
        $this->booking($other, '2027-03-03', '14:00', '15:00', 'pending');
        $this->booking($other, '2027-03-03', '16:00', '17:00', 'rejected');
        $this->booking($this->student, '2027-03-04', '10:00', '11:00', 'pending');

        $json = $this->actingAs($this->student)
            ->getJson(route('facilities.schedule', [$this->facility, 'from' => '2027-03-03']))
            ->assertOk()
            ->assertJsonPath('from', '2027-03-03')
            ->assertJsonPath('previous', '2027-03-01')
            ->assertJsonPath('next', '2027-03-05')
            ->assertJsonCount(2, 'days')
            ->assertDontSee('Someone Else')
            ->json();

        $wednesday = $this->statesOn('2027-03-03', $json);
        $this->assertSame('free', $wednesday['08:00']);
        $this->assertSame('approved', $wednesday['09:00']);
        $this->assertSame('approved', $wednesday['10:00']);
        $this->assertSame('break', $wednesday['13:00']);
        $this->assertSame('pending', $wednesday['14:00']);
        $this->assertSame('free', $wednesday['16:00'], 'A rejected booking frees the time again');

        $this->assertSame('mine', $this->statesOn('2027-03-04', $json)['10:00']);
    }

    public function test_schedule_opens_on_today_and_tomorrow(): void
    {
        $json = $this->actingAs($this->student)
            ->getJson(route('facilities.schedule', $this->facility))
            ->assertOk()
            ->assertJsonPath('from', '2027-03-01')
            ->assertJsonPath('previous', null)
            ->assertJsonPath('next', '2027-03-03')
            ->assertJsonPath('days.0.date', '2027-03-01')
            ->assertJsonPath('days.1.date', '2027-03-02')
            ->assertJsonCount(2, 'days')
            ->json();

        $this->assertStringStartsWith('Today', $json['days'][0]['weekday']);
        $this->assertStringStartsWith('Tomorrow', $json['days'][1]['weekday']);

        // Bookings need 12 hours' notice: all of today is too soon, tomorrow is open
        $this->assertSame(['past', 'break'], array_values(array_unique($this->statesOn('2027-03-01', $json))));
        $this->assertSame('free', $this->statesOn('2027-03-02', $json)['08:00']);
    }

    public function test_closed_days_are_shown_as_closed(): void
    {
        $this->facility->update(['closed_weekdays' => [7]]);

        $json = $this->actingAs($this->student)
            ->getJson(route('facilities.schedule', [$this->facility, 'from' => '2027-03-06']))
            ->assertOk()
            ->json();

        $sunday = collect($json['days'])->firstWhere('date', '2027-03-07');
        $this->assertNotNull($sunday['closed']);
        $this->assertSame(['closed'], array_values(array_unique(array_column($sunday['slots'], 'state'))));
    }

    public function test_past_days_start_at_today(): void
    {
        $this->actingAs($this->student)
            ->getJson(route('facilities.schedule', [$this->facility, 'from' => '2027-01-04']))
            ->assertOk()
            ->assertJsonPath('from', '2027-03-01')
            ->assertJsonPath('previous', null);
    }

    public function test_only_logged_in_students_can_see_the_schedule(): void
    {
        $this->getJson(route('facilities.schedule', $this->facility))->assertUnauthorized();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('facilities.schedule', $this->facility))
            ->assertRedirect();
    }

    public function test_a_time_taken_by_another_student_cannot_be_booked(): void
    {
        $this->booking(User::factory()->create(), '2027-03-03', '09:00', '11:00', 'pending');

        $this->actingAs($this->student)
            ->post(route('bookings.store', $this->facility), [
                'booking_date' => '2027-03-03',
                'start_time' => '10:00',
                'end_time' => '12:00',
                'purpose' => 'Study group',
            ])
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, Booking::count());
    }
}
