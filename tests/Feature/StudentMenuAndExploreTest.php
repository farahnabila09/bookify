<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentMenuAndExploreTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_menu_is_plain_links_then_a_profile_button(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['>Explore</a>', '>Book a Facility</a>', '>My Bookings</a>', 'Profile', 'My profile', 'Log out'], false)
            ->assertSee('href="'.route('facilities.walk-in').'" aria-current="false">Explore</a>', false)
            ->assertSee('class="site-nav-item active" href="'.route('home').'" aria-current="page">Book a Facility</a>', false)
            ->assertDontSee('>Walk-in Spaces</a>', false)
            ->assertDontSee('Admin Dashboard')
            ->assertDontSee('Other Facilities');
    }

    public function test_admin_pages_are_in_the_profile_dropdown(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['>Explore</a>', '>Book a Facility</a>', 'id="siteNavProfile"', 'Admin Dashboard', 'Statistics &amp; Users', 'Manage Facilities', 'Log out'], false)
            ->assertDontSee('My Bookings');
    }

    public function test_open_page_is_marked_active_in_the_menu(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('class="site-nav-item active" href="'.route('facilities.walk-in').'" aria-current="page">Explore</a>', false);
    }

    public function test_explore_has_dropdown_filters_and_no_book_or_walk_in_buttons(): void
    {
        Facility::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<select data-filter="type">', false)
            ->assertSee('<select data-filter="campus">', false)
            ->assertSee('<select data-filter="setting">', false)
            ->assertSee('id="facilities"', false)
            ->assertDontSee('mode-tab');
    }

    public function test_guest_can_open_walk_in_spaces(): void
    {
        $this->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('All spaces')
            ->assertDontSee('<body class="ws-dark">', false);
    }
}
