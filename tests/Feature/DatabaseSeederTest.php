<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(36, Facility::count());
        $this->assertSame(2, Facility::where('requires_booking', false)->count());
        $this->assertSame(2, Facility::where('name', 'Gelanggang Tenis 2')->count());
        $this->assertSame('admin', User::where('email', 'admin@bookify.com')->value('role'));
        $this->assertSame('student', User::where('email', 'student@siswa.upsi.edu.my')->value('role'));
        $this->assertSame(2, User::count());
    }

    public function test_seeder_does_not_overwrite_an_existing_admin_password(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@bookify.com',
            'password' => 'my-secret-password',
        ]);

        $this->seed();

        $this->assertTrue(Hash::check('my-secret-password', User::where('email', 'admin@bookify.com')->value('password')));
    }
}
