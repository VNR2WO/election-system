<?php

namespace Database\Factories;

use App\Models\PoliticalParty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PoliticalParty>
 */
class PoliticalPartyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Party',
            'abbreviation' => strtoupper(fake()->unique()->lexify('???')),
            'description' => fake()->sentence(),
        ];
    }
}
