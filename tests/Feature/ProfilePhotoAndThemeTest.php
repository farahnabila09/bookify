<?php

namespace Tests\Feature;

use App\Enums\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoAndThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_student_can_upload_a_profile_photo_and_see_it_in_the_menu(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('me.jpg')])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('photo_status');

        $student->refresh();
        Storage::disk('public')->assertExists($student->avatar);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertSee($student->avatar_url);
    }

    public function test_new_photo_replaces_the_old_file_and_remove_deletes_it(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('old.jpg')]);
        $oldPath = $student->refresh()->avatar;

        $this->actingAs($student)->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('new.png')]);
        $newPath = $student->refresh()->avatar;

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($student)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.edit'));

        Storage::disk('public')->assertMissing($newPath);
        $this->assertNull($student->refresh()->avatar);
    }

    public function test_profile_photo_must_be_a_small_image(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrorsIn('photo', 'avatar');

        $this->actingAs($student)
            ->post(route('profile.photo'), ['avatar' => UploadedFile::fake()->image('big.jpg')->size(3000)])
            ->assertSessionHasErrorsIn('photo', 'avatar');

        $this->assertNull($student->refresh()->avatar);
    }

    public function test_dark_mode_is_chosen_in_profile_settings_and_applies_to_every_page(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('home'))
            ->assertDontSee('color-scheme: dark');

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertSee('Settings')
            ->assertSee('Dark mode');

        $this->actingAs($student)
            ->patch(route('profile.theme'), ['theme' => 'dark'])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame(Theme::Dark, $student->refresh()->theme);

        foreach ([route('home'), route('facilities.walk-in'), route('profile.edit'), route('bookings.index')] as $url) {
            $this->actingAs($student)->get($url)->assertOk()->assertSee('color-scheme: dark');
        }

        $this->actingAs($student)->patch(route('profile.theme'), ['theme' => 'light']);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertDontSee('color-scheme: dark');
    }

    public function test_admin_can_use_dark_mode_too(): void
    {
        $admin = User::factory()->admin()->create(['theme' => 'dark']);

        $this->actingAs($admin)
            ->get(route('admin.bookings'))
            ->assertOk()
            ->assertSee('color-scheme: dark');
    }

    public function test_theme_must_be_light_or_dark(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->patch(route('profile.theme'), ['theme' => 'purple'])
            ->assertSessionHasErrors('theme');

        $this->assertSame(Theme::Light, $student->refresh()->theme);
    }

    public function test_change_password_form_is_hidden_until_asked_for(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertSee('id="passwordForm" hidden>', false)
            ->assertSee('Change password');
    }

    public function test_change_password_form_stays_open_when_there_is_an_error(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->from(route('profile.edit'))
            ->put(route('profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ]);

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertDontSee('id="passwordForm" hidden>', false)
            ->assertSee('Your current password is incorrect.');
    }
}
