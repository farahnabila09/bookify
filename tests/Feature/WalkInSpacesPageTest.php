<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WalkInSpacesPageTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function at(string $time): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 '.$time, 'Asia/Kuala_Lumpur'));
    }

    public function test_status_says_until_when_open_and_when_it_opens_when_closed(): void
    {
        $library = Facility::factory()->walkIn()->make(['opens_at' => '09:00', 'closes_at' => '22:00']);

        $this->at('10:00');
        $this->assertSame('open', $library->walkInStatus()['state']);
        $this->assertSame('Open · until 10:00 PM', $library->walkInStatus()['label']);

        $this->at('07:30');
        $this->assertSame('closed', $library->walkInStatus()['state']);
        $this->assertSame('Closed · opens 9:00 AM', $library->walkInStatus()['label']);
        $this->assertSame('9 AM – 10 PM', $library->shortHours());
    }

    public function test_closing_at_midnight_counts_until_the_end_of_the_day(): void
    {
        $lounge = Facility::factory()->walkIn()->make(['opens_at' => '08:00', 'closes_at' => '00:00']);

        $this->assertSame([[480, 1440]], $lounge->openPeriods());
        $this->assertSame('8 AM – 12 AM', $lounge->shortHours());

        $this->at('23:30');
        $this->assertSame('Open · until 12:00 AM', $lounge->walkInStatus()['label']);

        $this->at('00:30');
        $this->assertSame('Closed · opens 8:00 AM', $lounge->walkInStatus()['label']);
    }

    public function test_same_opening_and_closing_time_means_open_24_hours(): void
    {
        $surau = Facility::factory()->walkIn()->make(['opens_at' => '00:00', 'closes_at' => '00:00']);

        $this->at('03:15');

        $this->assertTrue($surau->isOpenAllDay());
        $this->assertSame('Open 24 hours', $surau->walkInStatus()['label']);
        $this->assertSame('Open 24 hours', $surau->shortHours());
    }

    public function test_space_marked_unavailable_is_temporarily_closed(): void
    {
        $this->at('12:00');

        $cafe = Facility::factory()->walkIn()->unavailable()->make();

        $this->assertSame('Temporarily closed', $cafe->walkInStatus()['label']);
    }

    public function test_page_shows_hero_live_count_timeline_and_only_walk_in_spaces(): void
    {
        $this->at('10:00');

        Facility::factory()->walkIn()->create(['name' => 'Perpustakaan Tuanku Bainun', 'category' => 'Library', 'opens_at' => '09:00', 'closes_at' => '22:00']);
        Facility::factory()->walkIn()->create(['name' => 'Student Lounge', 'category' => 'Lounge', 'opens_at' => '18:00', 'closes_at' => '23:00']);
        Facility::factory()->create(['name' => 'Gelanggang Badminton A1']);

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('<title>Walk-in Spaces | BOOKIFY</title>', false)
            ->assertSee('Find your spot at <em>UPSI.</em>', false)
            ->assertSee('1 of 2 open · now 10:00 AM')
            ->assertSee('When can you go?')
            ->assertSee('Open · until 10:00 PM')
            ->assertSee('Closed · opens 6:00 PM')
            ->assertSee('Showing 2 of 2 spaces')
            ->assertSee('Planning an event instead? <em>Book a room.</em>', false)
            ->assertSee(route('home').'#facilities', false)
            ->assertSee('Hours shown are the usual opening times and may change during exams and breaks.')
            ->assertDontSee('Gelanggang Badminton A1');
    }

    public function test_directory_groups_spaces_by_category_with_chip_counts(): void
    {
        Facility::factory()->walkIn()->create(['name' => 'Perpustakaan Tuanku Bainun', 'category' => 'Library', 'campus' => 'KSAJS']);
        Facility::factory()->walkIn()->create(['name' => 'Perpustakaan FSM', 'category' => 'Library']);
        Facility::factory()->walkIn()->create(['name' => 'Surau Al-Hidayah', 'category' => 'Surau']);

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('data-filter-category="library" aria-pressed="false"', false)
            ->assertSeeInOrder(['Library', '<span class="ws-chip-count">2</span>'], false)
            ->assertSeeInOrder(['id="wsGrouplibrary"', 'Library · <span data-group-count>2</span>', 'id="wsGroupsurau"'], false)
            ->assertSee('data-campus="KSAJS"', false)
            ->assertSee('No spaces match. Try another campus or category, or turn off Open now.')
            ->assertSee('id="wsOpenNow" aria-pressed="false"', false);
    }

    public function test_only_featured_spaces_get_a_large_photo_block(): void
    {
        $library = Facility::factory()->featured()->create(['name' => 'Perpustakaan Tuanku Bainun', 'category' => 'Library', 'campus' => 'KSAJS']);
        Facility::factory()->walkIn()->create(['name' => 'Student Lounge']);

        $response = $this->actingAs($this->student)->get(route('facilities.walk-in'))->assertOk();

        $response->assertSee('01 · Library · KSAJS Kampus Lama')
            ->assertSee('id="wsFeature'.$library->id.'"', false)
            ->assertSee('View details →')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=', false);

        $this->assertSame(1, substr_count($response->getContent(), 'class="ws-feature-card"'));
    }

    public function test_featured_section_is_hidden_when_nothing_is_featured(): void
    {
        Facility::factory()->walkIn()->create();

        $this->actingAs($this->student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertDontSee('Spaces worth the walk');
    }

    public function test_timeline_shows_six_spaces_then_a_show_all_button(): void
    {
        Facility::factory()->walkIn()->count(8)->create();

        $response = $this->actingAs($this->student)->get(route('facilities.walk-in'))->assertOk();

        $response->assertSee('Show all 8 spaces');
        $this->assertSame(2, substr_count($response->getContent(), 'data-tl-extra hidden'));
    }

    public function test_old_other_facilities_address_redirects_to_walk_in_spaces(): void
    {
        $this->actingAs($this->student)
            ->get('/other-facilities')
            ->assertStatus(301)
            ->assertRedirect('/walk-in-spaces');
    }

    public function test_admin_can_feature_a_walk_in_space_but_not_a_bookable_facility(): void
    {
        $admin = User::factory()->admin()->create();
        $form = [
            'category' => 'Library',
            'location' => 'Kampus Lama',
            'campus' => 'KSAJS',
            'setting' => 'indoor',
            'opens_at' => '09:00',
            'closes_at' => '09:00',
            'is_available' => '1',
            'is_featured' => '1',
        ];

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [...$form, 'name' => 'Perpustakaan Tuanku Bainun', 'requires_booking' => '0'])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [...$form, 'name' => 'Bilik Seminar Z', 'requires_booking' => '1'])
            ->assertSessionHasNoErrors();

        $library = Facility::where('name', 'Perpustakaan Tuanku Bainun')->first();

        $this->assertTrue($library->is_featured);
        $this->assertTrue($library->isOpenAllDay());
        $this->assertFalse(Facility::where('name', 'Bilik Seminar Z')->first()->is_featured);
    }
}
