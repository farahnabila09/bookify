<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_goes_to_explore_after_login(): void
    {
        $student = User::factory()->create(['password' => 'secret-password']);

        $this->post(route('login.submit'), ['email' => $student->email, 'password' => 'secret-password'])
            ->assertRedirect(route('facilities.walk-in'));
    }

    public function test_admin_goes_to_explore_after_login(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'secret-password']);

        $this->post(route('login.submit'), ['email' => $admin->email, 'password' => 'secret-password'])
            ->assertRedirect(route('facilities.walk-in'));
    }

    public function test_student_who_pressed_book_goes_on_to_the_booking_form(): void
    {
        $student = User::factory()->create(['password' => 'secret-password']);
        $facility = Facility::factory()->create();

        $this->get(route('bookings.create', $facility))->assertRedirect(route('login'));

        $this->post(route('login.submit'), ['email' => $student->email, 'password' => 'secret-password'])
            ->assertRedirect(route('bookings.create', $facility));
    }

    public function test_other_pages_asked_before_login_still_start_at_explore(): void
    {
        $student = User::factory()->create(['password' => 'secret-password']);

        $this->get(route('bookings.index'))->assertRedirect(route('login'));

        $this->post(route('login.submit'), ['email' => $student->email, 'password' => 'secret-password'])
            ->assertRedirect(route('facilities.walk-in'));
    }
}
