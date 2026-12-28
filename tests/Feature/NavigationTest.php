<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    private function makeFacility(): Facility
    {
        return Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'is_available' => true,
        ]);
    }

    public function test_guest_can_browse_facilities_without_logging_in(): void
    {
        $facility = $this->makeFacility();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bilik Seminar A')
            ->assertSee('Simplifying Facility Booking at UPSI.')
            ->assertSee('How booking works')
            ->assertSee('Ready to book?')
            ->assertSee('id="loginToBookModal"', false)
            ->assertSee('data-guest-book="'.route('bookings.create', $facility).'"', false)
            ->assertSee('data-facility-name="Bilik Seminar A"', false)
            ->assertSee('data-limit="15"', false)
            ->assertSee('id="seeMore"', false)
            ->assertSee('Explore')
            ->assertSee('Book a Facility')
            ->assertSee(route('register'))
            ->assertSee(route('login'))
            ->assertDontSee(route('bookings.index'))
            ->assertDontSee('Log out');

        $this->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('Log in to Book')
            ->assertSee(route('bookings.create', $facility))
            ->assertDontSee('Request a Booking');
    }

    public function test_logged_in_student_sees_the_normal_homepage_without_the_guest_welcome(): void
    {
        $facility = $this->makeFacility();

        $this->actingAs(User::factory()->create(['name' => 'Farah Nabila']))
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Hi, Farah!')
            ->assertSee(route('facilities.show', $facility))
            ->assertDontSee('How booking works')
            ->assertDontSee('id="loginToBookModal"', false)
            ->assertDontSee('data-limit="15"', false)
            ->assertDontSee('id="seeMore"', false)
            ->assertDontSee('data-guest-book="', false);
    }

    public function test_guest_who_clicks_book_logs_in_and_returns_to_the_booking_form(): void
    {
        $facility = $this->makeFacility();
        $student = User::factory()->create();

        $this->get(route('bookings.create', $facility))->assertRedirect(route('login'));

        $this->get(route('login'))->assertSee('to book this facility');

        $this->post(route('login.submit'), ['email' => $student->email, 'password' => 'password'])
            ->assertRedirect(route('bookings.create', $facility));
    }

    public function test_admin_login_ignores_a_booking_page_saved_as_a_guest(): void
    {
        $facility = $this->makeFacility();
        $admin = User::factory()->admin()->create();

        $this->get(route('bookings.create', $facility));

        $this->post(route('login.submit'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.bookings'));
    }

    public function test_after_login_student_lands_on_homepage_with_facilities(): void
    {
        $this->makeFacility();
        $student = User::factory()->create();

        $this->post(route('login.submit'), ['email' => $student->email, 'password' => 'password'])
            ->assertRedirect(route('home'));

        $this->get(route('home'))->assertOk()->assertSee('Bilik Seminar A');
    }

    public function test_student_sees_student_menu_and_logout(): void
    {
        $student = User::factory()->create(['name' => 'Farah Nabila']);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('My Bookings')
            ->assertSee('Profile')
            ->assertSee('Log out')
            ->assertSee(route('logout'))
            ->assertSee('Hi, Farah!')
            ->assertDontSee('Admin Dashboard');
    }

    public function test_admin_sees_admin_dashboard_link_and_no_my_bookings(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin']);

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee(route('admin.bookings'))
            ->assertSee('Log out')
            ->assertDontSee(route('bookings.index'));
    }

    public function test_success_message_is_shown_on_homepage(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['success' => 'Booking request submitted successfully!'])
            ->get(route('home'))
            ->assertSee('Booking request submitted successfully!');
    }

    public function test_shared_menu_with_logout_appears_on_other_pages(): void
    {
        $student = User::factory()->create();
        $facility = $this->makeFacility();

        foreach ([route('facilities.show', $facility), route('bookings.create', $facility), route('bookings.index')] as $url) {
            $this->actingAs($student)->get($url)->assertOk()->assertSee('Log out');
        }

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.bookings'))->assertOk()->assertSee('Log out');
    }

    public function test_logout_logs_the_user_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
