<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\CandidateEducation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidateEducation>
 */
class CandidateEducationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = fake()->numberBetween(1990, 2015);

        return [
            'candidate_id' => Candidate::factory(),
            'qualification' => fake()->randomElement(['Bachelor of Arts', 'Bachelor of Science', 'Juris Doctor', 'Master in Public Administration']),
            'field_of_study' => fake()->randomElement(['Political Science', 'Public Administration', 'Law', 'Economics']),
            'institution' => fake()->randomElement(['University of the Philippines', 'Ateneo de Manila University', 'De La Salle University', 'Polytechnic University of the Philippines']),
            'start_year' => $startYear,
            'end_year' => $startYear + 4,
            'is_highest' => false,
        ];
    }
}
