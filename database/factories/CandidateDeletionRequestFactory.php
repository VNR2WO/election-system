<?php

namespace Database\Factories;

use App\Enums\DeletionRequestStatus;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidateDeletionRequest>
 */
class CandidateDeletionRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidate_id' => Candidate::factory(),
            'requested_by' => User::factory(),
            'reviewed_by' => null,
            'reason' => fake()->sentence(),
            'status' => DeletionRequestStatus::Pending,
            'admin_remarks' => null,
            'reviewed_at' => null,
        ];
    }

    public function approved(?User $admin = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DeletionRequestStatus::Approved,
            'reviewed_by' => $admin?->id ?? User::factory()->admin(),
            'admin_remarks' => 'Approved upon verification.',
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(?User $admin = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DeletionRequestStatus::Rejected,
            'reviewed_by' => $admin?->id ?? User::factory()->admin(),
            'admin_remarks' => 'Insufficient justification provided.',
            'reviewed_at' => now(),
        ]);
    }
}
