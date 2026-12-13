<?php

namespace App\Http\Requests\Candidate;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use Illuminate\Validation\Rule;

class UpdateCandidateRequest extends BaseCandidateRequest
{
    public function authorize(): bool
    {
        $candidate = $this->route('candidate');

        return $candidate instanceof Candidate
            && ($this->user()?->can('update', $candidate) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = $this->candidateRules();

        if ($this->user()?->isAdmin()) {
            $rules['status'] = ['nullable', Rule::enum(CandidateStatus::class)];
            $rules['status_remarks'] = ['nullable', 'string', 'max:500'];
        }

        return $rules;
    }
}
