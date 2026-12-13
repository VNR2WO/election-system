<?php

namespace App\Http\Requests\Candidate;

use App\Models\Candidate;

class StoreCandidateRequest extends BaseCandidateRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Candidate::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->candidateRules();
    }
}
