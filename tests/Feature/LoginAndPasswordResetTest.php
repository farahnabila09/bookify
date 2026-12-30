<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class LoginAndPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_forgot_password_and_register_links(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'))
            ->assertSee('Remember me')
            ->assertSee(route('register'));
    }

    public function test_student_can_log_in_with_remember_me(): void
    {
        $student = User::factory()->create();

        $response = $this->post(route('login.submit'), [
            'email' => $student->email,
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('facilities.walk-in'));
        $this->assertAuthenticatedAs($student);
        $this->assertNotNull($student->fresh()->remember_token);
        $response->assertCookie(auth()->guard()->getRecallerName());
    }

    public function test_admin_is_redirected_to_explore(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login.submit'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('facilities.walk-in'));
    }

    public function test_wrong_password_shows_error(): void
    {
        $student = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login.submit'), ['email' => $student->email, 'password' => 'wrong-password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logged_in_user_visiting_login_is_redirected_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('home'));
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Send reset link');
    }

    public function test_reset_link_is_sent_to_registered_email(): void
    {
        Notification::fake();
        $student = User::factory()->create();

        $this->post(route('password.email'), ['email' => $student->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($student, ResetPassword::class);
    }

    public function test_unknown_email_gets_same_message_without_revealing_it(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertSessionHas('status')
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_mail_server_failure_shows_friendly_error_instead_of_crashing(): void
    {
        $student = User::factory()->create();
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $student->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }

    public function test_reset_password_page_renders_with_token(): void
    {
        $this->get(route('password.reset', ['token' => 'abc', 'email' => 'a@example.com']))
            ->assertOk()
            ->assertSee('Set a new password')
            ->assertSee('a@example.com');
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $student = User::factory()->create();
        $token = Password::createToken($student);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $student->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password-123', $student->fresh()->password));
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $student = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $student->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $student->fresh()->password));
    }
}
