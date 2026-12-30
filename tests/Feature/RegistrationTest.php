<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function form(string $email): array
    {
        return [
            'name' => 'Farah Nabila',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
    }

    public function test_register_page_renders(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('siswa.upsi.edu.my');
    }

    public function test_student_can_register_with_upsi_email(): void
    {
        $this->post(route('register.submit'), $this->form('farah@siswa.upsi.edu.my'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'farah@siswa.upsi.edu.my',
            'role' => 'student',
        ]);
    }

    public function test_full_name_is_saved_in_capital_letters_with_single_spaces(): void
    {
        $this->post(route('register.submit'), [...$this->form('siti@siswa.upsi.edu.my'), 'name' => '  siti   aminah binti ali '])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['email' => 'siti@siswa.upsi.edu.my', 'name' => 'SITI AMINAH BINTI ALI']);
        $this->get(route('register'))->assertSee('text-transform: uppercase', false);
    }

    public function test_upper_case_upsi_email_is_accepted_and_stored_in_lower_case(): void
    {
        $this->post(route('register.submit'), $this->form('  Farah@SISWA.UPSI.edu.my '))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['email' => 'farah@siswa.upsi.edu.my']);
    }

    public function test_non_upsi_email_is_rejected(): void
    {
        foreach (['farah@gmail.com', 'farah@upsi.edu.my.evil.com', 'farah@fakesiswa.upsi.edu.my'] as $email) {
            $this->from(route('register'))
                ->post(route('register.submit'), $this->form($email))
                ->assertRedirect(route('register'))
                ->assertSessionHasErrors('email');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_cannot_create_an_admin(): void
    {
        $this->post(route('register.submit'), [...$this->form('farah@siswa.upsi.edu.my'), 'role' => 'admin']);

        $this->assertSame('student', User::where('email', 'farah@siswa.upsi.edu.my')->value('role'));
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'farah@siswa.upsi.edu.my']);

        $this->post(route('register.submit'), $this->form('farah@siswa.upsi.edu.my'))
            ->assertSessionHasErrors('email');
    }
}
