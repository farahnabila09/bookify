<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\FacilityHoliday;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacilityHoliday>
 */
class FacilityHolidayFactory extends Factory
{
    /**
     * Define the model's default state: a one-day holiday next week.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = now()->addWeek()->toDateString();

        return [
            'facility_id' => Facility::factory(),
            'starts_on' => $date,
            'ends_on' => $date,
            'reason' => fake()->randomElement(['Hari Raya Aidilfitri', 'Deepavali', 'Maintenance']),
        ];
    }
}
