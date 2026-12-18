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
        foreach ($this->facilities() as $facility) {
            // The same name can exist on both campuses, so match on name + campus
            Facility::updateOrCreate(
                ['name' => $facility['name'], 'campus' => $facility['campus']],
                $facility,
            );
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

    /**
     * Demo rooms, UPSI sports facilities (KSAS = Kampus Baru, KSAJS = Kampus Lama) and walk-in spaces.
     *
     * @return array<int, array<string, mixed>>
     */
    private function facilities(): array
    {
        $demo = [
            ['name' => 'Bilik Seminar A', 'category' => 'Seminar Room', 'capacity' => 40, 'description' => 'Ruang untuk seminar dan perbincangan akademik.'],
            ['name' => 'Bilik Kuliah B', 'category' => 'Lecture Room', 'capacity' => 60, 'description' => 'Ruang untuk aktiviti pembelajaran.'],
            ['name' => 'Gelanggang Sukan A', 'category' => 'Sports Facility', 'capacity' => 20, 'description' => 'Ruang untuk aktiviti sukan.'],
        ];

        $demo = array_map(fn (array $facility) => [
            ...$facility,
            'location' => 'Kampus UPSI',
            'campus' => 'KSAS',
            'setting' => 'indoor',
        ], $demo);

        // [name, location, campus, setting]
        $sports = [
            // Indoor – Kompleks Sukan, KSAS
            ['Gelanggang Badminton A1', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton A2', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton A3', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton A4', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton B1', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton B2', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton B3', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Badminton B4', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Squash 1', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Squash 2', 'Kompleks Sukan', 'KSAS', 'indoor'],
            ['Gelanggang Hoki Dewan / Futsal', 'Kompleks Sukan', 'KSAS', 'indoor'],

            // Outdoor – KSAS
            ['Padang Istiadat – Ragbi', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Padang Istiadat – Bola Sepak', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Padang B', 'Stadium Mini', 'KSAS', 'outdoor'],
            ['Padang Ragbi 1', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Bola Jaring 2', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Sepak Takraw 1', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Sepak Takraw 2', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Tenis 1', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Tenis 2', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Bola Tampar 1', 'Padang Universiti', 'KSAS', 'outdoor'],
            ['Gelanggang Serbaguna 2 – Futsal / Bola Baling', 'Padang Universiti', 'KSAS', 'outdoor'],

            // Outdoor – KSAJS
            ['Gelanggang Bola Jaring 1', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Padang Bola Sepak 2', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Zon 3 (Depan Muzium)', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Zon 5 (Sebelah Jalan Utama)', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Zon 5 (Hadapan Dewan Sri Tanjung)', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Gelanggang Tenis 2', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Gelanggang Serbaguna 1 – Futsal / Bola Baling / Hoki Dewan', 'Padang Universiti', 'KSAJS', 'outdoor'],
            ['Gelanggang Bola Keranjang', 'Padang Universiti', 'KSAJS', 'outdoor'],
        ];

        $sports = array_map(fn (array $row) => [
            'name' => $row[0],
            'category' => 'Sports Facility',
            'location' => $row[1],
            'campus' => $row[2],
            'setting' => $row[3],
        ], $sports);

        $rooms = [
            [
                'name' => 'Bilik Sekretariat',
                'category' => 'Meeting Room',
                'location' => 'Kompleks Sukan',
                'campus' => 'KSAS',
                'setting' => 'indoor',
            ],
        ];

        // No booking needed: students just come during opening hours
        $walkIn = [
            [
                'name' => 'Student Lounge',
                'category' => 'Study Space',
                'location' => 'Kampus Sultan Azlan Shah',
                'campus' => 'KSAS',
                'setting' => 'indoor',
                'requires_booking' => false,
                'opens_at' => '08:00',
                'closes_at' => '22:00',
                'description' => 'Ruang santai dan belajar untuk semua pelajar UPSI.',
            ],
            [
                'name' => 'Perpustakaan Tuanku Bainun',
                'category' => 'Library',
                'location' => 'Perpustakaan Tuanku Bainun',
                'campus' => 'KSAJS',
                'setting' => 'indoor',
                'requires_booking' => false,
                'opens_at' => '08:00',
                'closes_at' => '22:00',
                'description' => 'Perpustakaan utama UPSI untuk membaca dan mengulang kaji.',
            ],
        ];

        return array_map(fn (array $facility) => [
            'is_available' => true,
            'requires_booking' => true,
            ...$facility,
        ], [...$demo, ...$sports, ...$rooms, ...$walkIn]);
    }
}
