<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Bilik '.fake()->unique()->bothify('?##'),
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => true,
            'is_featured' => false,
            'opens_at' => null,
            'closes_at' => null,
            'capacity' => 40,
            'description' => 'Ruang untuk aktiviti akademik.',
            'image' => null,
            'is_available' => true,
        ];
    }

    /**
     * Indicate that the facility cannot be booked.
     */
    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => false,
        ]);
    }

    /**
     * A walk-in space (no booking needed) open 8:00 AM – 10:00 PM.
     */
    public function walkIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'Study Space',
            'requires_booking' => false,
            'opens_at' => '08:00',
            'closes_at' => '22:00',
        ]);
    }

    /**
     * A walk-in space shown with a large photo on the Walk-in Spaces page.
     */
    public function featured(): static
    {
        return $this->walkIn()->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
