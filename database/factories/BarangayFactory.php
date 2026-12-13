<?php

namespace Database\Factories;

use App\Models\Barangay;
use App\Models\CityMunicipality;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barangay>
 */
class BarangayFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'city_municipality_id' => CityMunicipality::factory(),
            'code' => fake()->unique()->numerify('#########'),
            'name' => 'Barangay '.fake()->unique()->streetName(),
        ];
    }
}
