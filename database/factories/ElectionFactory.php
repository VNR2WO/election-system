<?php

namespace Database\Factories;

use App\Enums\ElectionStatus;
use App\Models\Election;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Election>
 */
class ElectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->year().' '.fake()->randomElement(['National and Local', 'Barangay and SK', 'Special']).' Elections',
            'election_type' => fake()->randomElement(['National & Local', 'National', 'Local', 'Barangay & SK']),
            'election_date' => fake()->dateTimeBetween('+1 month', '+2 years')->format('Y-m-d'),
            'description' => fake()->sentence(),
            'status' => ElectionStatus::Upcoming,
        ];
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ElectionStatus::Ongoing,
        ]);
    }
}
