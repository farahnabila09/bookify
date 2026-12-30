<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FacilityBookingHoursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 1 March 2027, 08:00 Malaysia time
        Carbon::setTestNow(Carbon::parse('2027-03-01 08:00'));
        Notification::fake();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Gelanggang Badminton A2',
            'category' => 'Sports Facility',
            'location' => 'Kompleks Sukan',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => '1',
            'capacity' => 20,
            'is_available' => '1',
            ...$overrides,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function bookingRequest(string $start, string $end): array
    {
        return [
            'booking_date' => '2027-03-03',
            'start_time' => $start,
            'end_time' => $end,
            'purpose' => 'Club practice',
        ];
    }

    public function test_new_and_existing_facilities_keep_eight_to_six_with_a_lunch_break(): void
    {
        $facility = Facility::factory()->create();

        $this->assertSame(['08:00', '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'], $facility->bookingStartTimes());
        $this->assertSame(['09:00', '10:00', '11:00', '12:00', '13:00', '15:00', '16:00', '17:00', '18:00'], $facility->bookingEndTimes());
        $this->assertSame('8:00 AM – 6:00 PM · Lunch break 1:00 PM – 2:00 PM', $facility->bookingHoursLabel());
    }

    public function test_admin_sets_booking_hours_and_turns_off_the_lunch_break(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.facilities.store'), $this->form([
                'booking_opens_hour' => '8',
                'booking_closes_hour' => '22',
                'has_lunch_break' => '0',
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::where('name', 'Gelanggang Badminton A2')->sole();
        $this->assertSame(8, $facility->booking_opens_hour);
        $this->assertSame(22, $facility->booking_closes_hour);
        $this->assertFalse($facility->has_lunch_break);
        $this->assertContains('13:00', $facility->bookingStartTimes());
        $this->assertSame('21:00', last($facility->bookingStartTimes()));
    }

    public function test_closing_time_must_be_after_opening_time(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.facilities.store'), $this->form([
                'booking_opens_hour' => '17',
                'booking_closes_hour' => '9',
            ]))
            ->assertSessionHasErrors(['booking_closes_hour' => 'The closing time must be after the opening time.']);

        $this->assertDatabaseCount('facilities', 0);
    }

    public function test_editing_without_the_hours_fields_keeps_the_current_hours(): void
    {
        $facility = Facility::factory()->create(['booking_opens_hour' => 7, 'booking_closes_hour' => 21, 'has_lunch_break' => false]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.facilities.update', $facility), $this->form(['name' => $facility->name]))
            ->assertSessionHasNoErrors();

        $facility->refresh();
        $this->assertSame(7, $facility->booking_opens_hour);
        $this->assertSame(21, $facility->booking_closes_hour);
        $this->assertFalse($facility->has_lunch_break);
    }

    public function test_admin_form_shows_the_booking_hours_section(): void
    {
        $facility = Facility::factory()->create(['booking_opens_hour' => 9, 'booking_closes_hour' => 20]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('id="bookingHours"', false)
            ->assertSee('<option value="9" selected>9:00 AM</option>', false)
            ->assertSee('<option value="20" selected>8:00 PM</option>', false);
    }

    public function test_booking_form_and_facility_page_follow_the_facility_hours(): void
    {
        $facility = Facility::factory()->create(['booking_opens_hour' => 10, 'booking_closes_hour' => 22]);
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('bookings.create', $facility))
            ->assertOk()
            ->assertSee('<option'."\n".'                                    value="21:00"', false)
            ->assertDontSee('value="08:00"', false)
            ->assertSee('10:00 AM – 10:00 PM · Lunch break 1:00 PM – 2:00 PM');

        $this->actingAs($student)
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('Booking hours')
            ->assertSee('10:00 AM – 10:00 PM');
    }

    public function test_bookings_outside_the_hours_or_over_lunch_are_refused(): void
    {
        $facility = Facility::factory()->create(['booking_opens_hour' => 9, 'booking_closes_hour' => 17]);
        $student = User::factory()->create();

        foreach ([['08:00', '10:00'], ['16:00', '18:00'], ['12:00', '15:00'], ['09:30', '10:30']] as [$start, $end]) {
            $this->actingAs($student)
                ->post(route('bookings.store', $facility), $this->bookingRequest($start, $end))
                ->assertSessionHasErrors('start_time');
        }

        $this->assertDatabaseCount('bookings', 0);

        $this->actingAs($student)
            ->post(route('bookings.store', $facility), $this->bookingRequest('14:00', '17:00'))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Booking::count());
    }

    public function test_without_a_lunch_break_a_booking_can_run_through_one_pm(): void
    {
        $facility = Facility::factory()->create(['has_lunch_break' => false]);

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $facility), $this->bookingRequest('12:00', '15:00'))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Booking::count());
    }

    public function test_schedule_rows_follow_the_facility_hours(): void
    {
        $facility = Facility::factory()->create(['booking_opens_hour' => 7, 'booking_closes_hour' => 22, 'has_lunch_break' => false]);

        $json = $this->actingAs(User::factory()->create())
            ->getJson(route('facilities.schedule', [$facility, 'from' => '2027-03-03']))
            ->assertOk()
            ->json();

        $slots = $json['days'][0]['slots'];
        $this->assertCount(15, $slots);
        $this->assertSame('07:00', $slots[0]['start']);
        $this->assertSame('22:00', end($slots)['end']);
        $this->assertNotContains('break', array_column($slots, 'state'));
    }
}
