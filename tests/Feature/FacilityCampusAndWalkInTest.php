<?php

namespace Tests\Feature;

use App\Enums\Campus;
use App\Enums\FacilitySetting;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilityCampusAndWalkInTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->student = User::factory()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Gelanggang Tenis 2',
            'category' => 'Sports Facility',
            'location' => 'Padang Universiti',
            'campus' => 'KSAS',
            'setting' => 'outdoor',
            'requires_booking' => '1',
            'is_available' => '1',
            ...$overrides,
        ];
    }

    // ---------- Student side ----------

    public function test_explore_shows_only_bookable_facilities_and_other_facilities_shows_walk_in(): void
    {
        Facility::factory()->create(['name' => 'Gelanggang Badminton A1', 'campus' => 'KSAS', 'setting' => 'indoor']);
        Facility::factory()->walkIn()->create(['name' => 'Student Lounge', 'campus' => 'KSAJS']);

        $this->actingAs($this->student)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Facilities to Book')
            ->assertSee('Gelanggang Badminton A1')
            ->assertDontSee('Student Lounge')
            ->assertSee('KSAS · Kampus Baru')
            ->assertSee('bookify-logo.png');

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('Walk-in Spaces')
            ->assertSee('Student Lounge')
            ->assertSee('No booking needed')
            ->assertSeeInOrder(['KSAJS', 'Kampus Lama'])
            ->assertDontSee('Gelanggang Badminton A1');
    }

    public function test_walk_in_page_shows_hours_and_no_booking_button(): void
    {
        $lounge = Facility::factory()->walkIn()->create(['name' => 'Student Lounge']);

        $this->actingAs($this->student)
            ->get(route('facilities.show', $lounge))
            ->assertOk()
            ->assertSee('No booking needed')
            ->assertSee('8:00 AM – 10:00 PM')
            ->assertDontSee(route('bookings.create', $lounge));
    }

    public function test_bookable_page_still_has_booking_button(): void
    {
        $court = Facility::factory()->create(['setting' => 'indoor']);

        $this->actingAs($this->student)
            ->get(route('facilities.show', $court))
            ->assertOk()
            ->assertSee(route('bookings.create', $court))
            ->assertSee('Indoor');
    }

    public function test_student_cannot_book_a_walk_in_space(): void
    {
        $lounge = Facility::factory()->walkIn()->create();

        $this->actingAs($this->student)
            ->get(route('bookings.create', $lounge))
            ->assertNotFound();

        $this->actingAs($this->student)
            ->post(route('bookings.store', $lounge), [
                'booking_date' => now()->addDays(3)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '10:00',
                'purpose' => 'Study group',
            ])
            ->assertNotFound();

        $this->assertSame(0, Booking::count());
    }

    public function test_open_now_follows_opening_hours(): void
    {
        $lounge = Facility::factory()->walkIn()->make();

        $this->travelTo(today()->setTime(9, 0));
        $this->assertTrue($lounge->isOpenNow());

        $this->travelTo(today()->setTime(23, 0));
        $this->assertFalse($lounge->isOpenNow());

        $lateNight = Facility::factory()->walkIn()->make(['opens_at' => '20:00', 'closes_at' => '02:00']);
        $this->assertTrue($lateNight->isOpenNow());

        $this->assertNull(Facility::factory()->make()->isOpenNow());
    }

    // ---------- Admin side ----------

    public function test_admin_can_add_a_walk_in_space_with_opening_hours(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'name' => 'Student Lounge',
                'category' => 'Study Space',
                'setting' => 'indoor',
                'campus' => 'KSAJS',
                'requires_booking' => '0',
                'opens_at' => '08:00',
                'closes_at' => '22:00',
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $lounge = Facility::where('name', 'Student Lounge')->firstOrFail();

        $this->assertTrue($lounge->isWalkIn());
        $this->assertSame(Campus::Ksajs, $lounge->campus);
        $this->assertSame(FacilitySetting::Indoor, $lounge->setting);
        $this->assertSame('8:00 AM – 10:00 PM', $lounge->openingHours());
    }

    public function test_walk_in_space_needs_opening_hours(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['requires_booking' => '0']))
            ->assertSessionHasErrors(['opens_at', 'closes_at']);
    }

    public function test_opening_hours_are_cleared_when_booking_is_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'requires_booking' => '1',
                'opens_at' => '08:00',
                'closes_at' => '22:00',
            ]));

        $court = Facility::where('name', 'Gelanggang Tenis 2')->firstOrFail();

        $this->assertFalse($court->isWalkIn());
        $this->assertNull($court->opens_at);
    }

    public function test_campus_must_be_valid(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['campus' => 'KL', 'setting' => 'roof']))
            ->assertSessionHasErrors(['campus', 'setting']);
    }

    public function test_same_name_is_allowed_on_the_other_campus_only(): void
    {
        Facility::factory()->create(['name' => 'Gelanggang Tenis 2', 'campus' => 'KSAS']);

        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['campus' => 'KSAS']))
            ->assertSessionHasErrors('name');

        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form(['campus' => 'KSAJS']))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Facility::where('name', 'Gelanggang Tenis 2')->count());
    }

    public function test_walk_in_spaces_are_never_suggested_as_replacement_rooms(): void
    {
        $facility = Facility::factory()->create(['category' => 'Study Space']);
        $sameCampus = Facility::factory()->create(['name' => 'Bilik KSAS', 'category' => 'Study Space', 'campus' => 'KSAS']);
        Facility::factory()->create(['name' => 'Bilik KSAJS', 'category' => 'Study Space', 'campus' => 'KSAJS']);
        Facility::factory()->walkIn()->create(['name' => 'Student Lounge']);

        $booking = Booking::create([
            'user_id' => $this->student->id,
            'facility_id' => $facility->id,
            'requester_name' => $this->student->name,
            'requester_email' => $this->student->email,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
            'status' => 'pending',
        ]);

        $suggestions = $facility->alternativesFor($booking);

        $this->assertNotContains('Student Lounge', $suggestions->pluck('name'));
        $this->assertTrue($suggestions->first()->is($sameCampus));
    }
}
