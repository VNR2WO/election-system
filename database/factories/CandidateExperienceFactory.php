<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\CandidateExperience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidateExperience>
 */
class CandidateExperienceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidate_id' => Candidate::factory(),
            'organization' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'description' => fake()->sentence(),
            'start_date' => '2018-01-15',
            'end_date' => '2022-06-30',
            'is_current' => false,
        ];
    }
}
