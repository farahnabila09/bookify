<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\FacilityPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacilityPhoto>
 */
class FacilityPhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'path' => 'facilities/'.fake()->uuid().'.jpg',
            'sort_order' => 0,
        ];
    }
}
