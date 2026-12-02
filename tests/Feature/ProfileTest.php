<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_profile(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_profile(): void
    {
        $student = User::factory()->create(['name' => 'Farah Nabila', 'email' => 'farah@siswa.upsi.edu.my']);

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Farah Nabila')
            ->assertSee('farah@siswa.upsi.edu.my')
            ->assertSee('Change password');
    }

    public function test_admin_can_view_profile_too(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Administrator');
    }

    public function test_user_can_update_name_but_not_email_or_role(): void
    {
        $student = User::factory()->create(['email' => 'farah@siswa.upsi.edu.my']);

        $this->actingAs($student)
            ->patch(route('profile.update'), [
                'name' => 'Farah Nabila Binti Ahmad',
                'email' => 'hacker@gmail.com',
                'role' => 'admin',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('profile_status');

        $student->refresh();
        $this->assertSame('Farah Nabila Binti Ahmad', $student->name);
        $this->assertSame('farah@siswa.upsi.edu.my', $student->email);
        $this->assertSame('student', $student->role);
    }

    public function test_name_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->patch(route('profile.update'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_user_can_change_password(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('password_status');

        $this->assertTrue(Hash::check('new-password-123', $student->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put(route('profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertSessionHasErrorsIn('password', 'current_password');

        $this->assertTrue(Hash::check('password', $student->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_and_long_enough(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrorsIn('password', 'password');
    }

    public function test_profile_link_is_in_navigation(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertSee(route('profile.edit'));
    }
}
