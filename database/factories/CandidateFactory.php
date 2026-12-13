<?php

namespace Database\Factories;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\PoliticalParty;
use App\Models\Position;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'election_id' => Election::factory(),
            'user_id' => User::factory(),
            'position_id' => Position::factory(),
            'political_party_id' => PoliticalParty::factory(),
            'region_id' => Region::factory(),
            'province_id' => null,
            'city_municipality_id' => null,
            'barangay_id' => null,
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->lastName(),
            'last_name' => fake()->lastName(),
            'suffix' => null,
            'birth_date' => fake()->date('Y-m-d', '-25 years'),
            'occupation' => fake()->jobTitle(),
            'contact_number' => '+639'.fake()->numerify('#########'),
            'contact_email' => fake()->safeEmail(),
            'residential_address' => fake()->address(),
            'photo' => null,
            'biography' => fake()->paragraph(),
            'status' => CandidateStatus::Active,
        ];
    }

    public function independent(): static
    {
        return $this->state(fn (array $attributes) => [
            'political_party_id' => null,
        ]);
    }
}
