<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\FacilityHoliday;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class FacilityClosedDaysTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        // Monday, 1 March 2027
        $this->travelTo(Carbon::parse('2027-03-01 08:00:00'));

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Gelanggang Squash 1',
            'category' => 'Sports Facility',
            'location' => 'Kompleks Sukan',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => '1',
            'is_available' => '1',
            ...$overrides,
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function bookingRequest(Facility $facility, array $overrides = []): TestResponse
    {
        return $this->actingAs($this->student)->post(route('bookings.store', $facility), [
            'booking_date' => '2027-03-04',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Practice',
            ...$overrides,
        ]);
    }

    public function test_admin_saves_weekly_closed_days_and_holidays(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'closed_weekdays' => ['5', '7'],
                'holidays' => [
                    ['starts_on' => '2027-03-20', 'ends_on' => '2027-03-22', 'reason' => 'Hari Raya Aidilfitri'],
                ],
                'new_holiday' => ['starts_on' => '2027-04-05', 'ends_on' => '', 'reason' => ''],
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::firstWhere('name', 'Gelanggang Squash 1');

        $this->assertSame([5, 7], $facility->closedWeekdays());
        $this->assertCount(2, $facility->holidays);
        $this->assertSame('2027-04-05', $facility->holidays[1]->ends_on->toDateString());
        $this->assertNull($facility->holidays[1]->reason);
    }

    public function test_updating_replaces_the_holiday_list(): void
    {
        $facility = Facility::factory()->create(['name' => 'Gelanggang Squash 1', 'closed_weekdays' => [5]]);
        FacilityHoliday::factory()->for($facility)->create(['starts_on' => '2027-03-10', 'ends_on' => '2027-03-10']);

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form())
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();

        $this->assertSame([], $facility->closedWeekdays());
        $this->assertCount(0, $facility->holidays);
    }

    public function test_edit_form_shows_saved_closed_days_and_holidays(): void
    {
        $facility = Facility::factory()->create(['closed_weekdays' => [5]]);
        FacilityHoliday::factory()->for($facility)->create([
            'starts_on' => '2027-03-20',
            'ends_on' => '2027-03-22',
            'reason' => 'Hari Raya Aidilfitri',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Closed days &amp; holidays', false)
            ->assertSee('name="closed_weekdays[]" value="5" checked', false)
            ->assertSee('20 Mar 2027 – 22 Mar 2027')
            ->assertSee('Hari Raya Aidilfitri');
    }

    public function test_holiday_cannot_end_before_it_starts(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'new_holiday' => ['starts_on' => '2027-03-10', 'ends_on' => '2027-03-08', 'reason' => 'Oops'],
            ]))
            ->assertSessionHasErrors('new_holiday.ends_on');

        $this->assertSame(0, FacilityHoliday::count());
    }

    public function test_admin_is_warned_about_bookings_on_a_new_closed_day_without_cancelling_them(): void
    {
        $facility = Facility::factory()->create(['name' => 'Gelanggang Squash 1']);
        $booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => '2027-03-05',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Practice',
            'status' => 'approved',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form(['closed_weekdays' => ['5']]))
            ->assertSessionHas('success', fn (string $message) => str_contains($message, '1 upcoming booking(s) fall on a closed day'));

        $this->assertSame('approved', $booking->fresh()->status);
    }

    public function test_student_cannot_book_on_a_weekly_closed_day(): void
    {
        $facility = Facility::factory()->create(['closed_weekdays' => [5]]);

        $this->bookingRequest($facility, ['booking_date' => '2027-03-05'])
            ->assertSessionHasErrors('booking_date');

        $this->assertSame(0, Booking::count());
    }

    public function test_student_cannot_book_during_a_holiday(): void
    {
        $facility = Facility::factory()->create();
        FacilityHoliday::factory()->for($facility)->create([
            'starts_on' => '2027-03-03',
            'ends_on' => '2027-03-05',
            'reason' => 'Maintenance',
        ]);

        $this->bookingRequest($facility, ['booking_date' => '2027-03-04'])
            ->assertSessionHasErrors(['booking_date' => 'This facility is closed on this date (Maintenance). Please choose another date.']);
    }

    public function test_student_can_book_on_an_open_day(): void
    {
        $facility = Facility::factory()->create(['closed_weekdays' => [5]]);

        $this->bookingRequest($facility, ['booking_date' => '2027-03-04'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertSame(1, Booking::count());
    }

    public function test_walk_in_space_shows_closed_today_on_a_holiday(): void
    {
        // 10:00 on Monday, inside the 8 AM – 10 PM opening hours
        $this->travelTo(Carbon::parse('2027-03-01 10:00:00'));

        $space = Facility::factory()->walkIn()->create(['name' => 'Student Lounge']);
        FacilityHoliday::factory()->for($space)->create([
            'starts_on' => '2027-03-01',
            'ends_on' => '2027-03-01',
            'reason' => 'Hari Raya Aidilfitri',
        ]);

        $this->assertFalse($space->fresh()->isOpenNow());

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('Closed today')
            ->assertDontSee('Hari Raya Aidilfitri');
    }

    public function test_walk_in_page_says_only_closed_today_on_a_weekly_closed_day(): void
    {
        // Sunday, 7 March 2027 at 10:00
        $this->travelTo(Carbon::parse('2027-03-07 10:00:00'));

        Facility::factory()->walkIn()->create(['name' => 'Student Lounge', 'closed_weekdays' => [7]]);

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('Closed today')
            ->assertDontSee('Closed every Sunday');
    }

    public function test_facility_page_lists_closed_days_and_upcoming_holidays(): void
    {
        $facility = Facility::factory()->create(['closed_weekdays' => [5]]);
        FacilityHoliday::factory()->for($facility)->create([
            'starts_on' => '2027-03-20',
            'ends_on' => '2027-03-22',
            'reason' => 'Hari Raya Aidilfitri',
        ]);
        FacilityHoliday::factory()->for($facility)->create([
            'starts_on' => '2027-02-01',
            'ends_on' => '2027-02-02',
            'reason' => 'Old holiday',
        ]);

        $this->actingAs($this->student)
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('Every Friday')
            ->assertSee('20 Mar – 22 Mar 2027 · Hari Raya Aidilfitri')
            ->assertDontSee('Old holiday');
    }
}
