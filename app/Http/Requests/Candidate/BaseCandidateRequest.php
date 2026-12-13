<?php

namespace App\Http\Requests\Candidate;

use App\Services\GeographyValidationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class BaseCandidateRequest extends FormRequest
{
    /**
     * Shared candidate validation rules used by create and update requests.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function candidateRules(): array
    {
        return [
            'election_id' => ['required', 'integer', 'exists:elections,id'],
            'position_id' => ['required', 'integer', 'exists:positions,id'],
            'political_party_id' => ['nullable', 'integer', 'exists:political_parties,id'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'city_municipality_id' => ['nullable', 'integer', 'exists:city_municipalities,id'],
            'barangay_id' => ['nullable', 'integer', 'exists:barangays,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'occupation' => ['nullable', 'string', 'max:150'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'residential_address' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'biography' => ['nullable', 'string', 'max:5000'],
            'educations' => ['nullable', 'array', 'max:20'],
            'educations.*.qualification' => ['required_with:educations.*.institution', 'nullable', 'string', 'max:150'],
            'educations.*.field_of_study' => ['nullable', 'string', 'max:150'],
            'educations.*.institution' => ['required_with:educations.*.qualification', 'nullable', 'string', 'max:200'],
            'educations.*.start_year' => ['nullable', 'integer', 'min:1940', 'max:2100'],
            'educations.*.end_year' => ['nullable', 'integer', 'min:1940', 'max:2100'],
            'educations.*.is_highest' => ['nullable', 'boolean'],
            'experiences' => ['nullable', 'array', 'max:30'],
            'experiences.*.organization' => ['required_with:experiences.*.job_title', 'nullable', 'string', 'max:200'],
            'experiences.*.job_title' => ['required_with:experiences.*.organization', 'nullable', 'string', 'max:150'],
            'experiences.*.description' => ['nullable', 'string', 'max:1000'],
            'experiences.*.start_date' => ['nullable', 'date'],
            'experiences.*.end_date' => ['nullable', 'date'],
            'experiences.*.is_current' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(GeographyValidationService $geographyValidationService): array
    {
        return [
            function (Validator $validator) use ($geographyValidationService): void {
                $geographyValidationService->validateCandidateGeography($validator, $this->all());
                $this->validateEducationYearRanges($validator);
                $this->validateExperienceDateRanges($validator);
            },
        ];
    }

    private function validateEducationYearRanges(Validator $validator): void
    {
        $educations = $this->input('educations', []);

        if (! is_array($educations)) {
            return;
        }

        foreach ($educations as $index => $education) {
            if (! is_array($education)) {
                continue;
            }

            $startYear = $education['start_year'] ?? null;
            $endYear = $education['end_year'] ?? null;

            if ($startYear !== null && $startYear !== '' && $endYear !== null && $endYear !== '' && (int) $endYear < (int) $startYear) {
                $validator->errors()->add("educations.{$index}.end_year", 'End year cannot be earlier than start year.');
            }
        }
    }

    private function validateExperienceDateRanges(Validator $validator): void
    {
        $experiences = $this->input('experiences', []);

        if (! is_array($experiences)) {
            return;
        }

        foreach ($experiences as $index => $experience) {
            if (! is_array($experience)) {
                continue;
            }

            $isCurrent = ! empty($experience['is_current']);
            $startDate = $experience['start_date'] ?? null;
            $endDate = $experience['end_date'] ?? null;

            if (! $isCurrent && ! empty($startDate) && ! empty($endDate) && strtotime((string) $endDate) < strtotime((string) $startDate)) {
                $validator->errors()->add("experiences.{$index}.end_date", 'End date cannot be earlier than start date.');
            }
        }
    }
}
