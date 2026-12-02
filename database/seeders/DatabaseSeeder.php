<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'description' => 'Ruang untuk seminar dan perbincangan akademik.',
            'is_available' => true,
        ]);

        Facility::create([
            'name' => 'Bilik Kuliah B',
            'category' => 'Lecture Room',
            'location' => 'Kampus UPSI',
            'capacity' => 60,
            'description' => 'Ruang untuk aktiviti pembelajaran.',
            'is_available' => true,
        ]);

        Facility::create([
            'name' => 'Gelanggang Sukan A',
            'category' => 'Sports Facility',
            'location' => 'Kampus UPSI',
            'capacity' => 20,
            'description' => 'Ruang untuk aktiviti sukan.',
            'is_available' => true,
        ]);
    }
}
