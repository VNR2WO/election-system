<?php

namespace Database\Factories;

use App\Models\CityMunicipality;
use App\Models\Province;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CityMunicipality>
 */
class CityMunicipalityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'region_id' => Region::factory(),
            'province_id' => fn (array $attributes) => Province::factory([
                'region_id' => $attributes['region_id'],
            ]),
            'code' => fake()->unique()->numerify('######000'),
            'name' => fake()->unique()->city(),
            'type' => fake()->randomElement(['City', 'Municipality']),
        ];
    }

    public function independent(): static
    {
        return $this->state(fn (array $attributes) => [
            'province_id' => null,
            'type' => 'City',
        ]);
    }

    public function forProvince(Province $province): static
    {
        return $this->state(fn (array $attributes) => [
            'region_id' => $province->region_id,
            'province_id' => $province->id,
        ]);
    }
}
