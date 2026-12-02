<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed facilities and demo accounts.
     *
     * Safe to run more than once: existing facilities are updated, not duplicated,
     * and existing accounts (and their passwords) are left unchanged.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Bilik Seminar A',
                'category' => 'Seminar Room',
                'location' => 'Kampus UPSI',
                'capacity' => 40,
                'description' => 'Ruang untuk seminar dan perbincangan akademik.',
                'is_available' => true,
            ],
            [
                'name' => 'Bilik Kuliah B',
                'category' => 'Lecture Room',
                'location' => 'Kampus UPSI',
                'capacity' => 60,
                'description' => 'Ruang untuk aktiviti pembelajaran.',
                'is_available' => true,
            ],
            [
                'name' => 'Gelanggang Sukan A',
                'category' => 'Sports Facility',
                'location' => 'Kampus UPSI',
                'capacity' => 20,
                'description' => 'Ruang untuk aktiviti sukan.',
                'is_available' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }

        User::firstOrCreate(
            ['email' => 'admin@bookify.com'],
            ['name' => 'Admin BOOKIFY', 'password' => 'password', 'role' => 'admin'],
        );

        User::firstOrCreate(
            ['email' => 'student@siswa.upsi.edu.my'],
            ['name' => 'Pelajar Demo', 'password' => 'password', 'role' => 'student'],
        );
    }
}
