<?php

namespace App\Services;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CandidateService
{
    public function __construct(private ActivityLogger $activityLogger) {}

    /**
     * Create a new candidate with nested educations, experiences, photo, and status log.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws Throwable
     */
    public function create(array $data, User $actor, ?UploadedFile $photo = null): Candidate
    {
        $storedPhotoPath = null;

        if ($photo !== null) {
            $storedPhotoPath = $photo->store('candidates', 'local');
        }

        try {
            return DB::transaction(function () use ($data, $actor, $storedPhotoPath): Candidate {
                $candidateData = Arr::only($data, [
                    'election_id',
                    'position_id',
                    'political_party_id',
                    'region_id',
                    'province_id',
                    'city_municipality_id',
                    'barangay_id',
                    'first_name',
                    'middle_name',
                    'last_name',
                    'suffix',
                    'birth_date',
                    'occupation',
                    'contact_number',
                    'contact_email',
                    'residential_address',
                    'biography',
                ]);

                $candidate = new Candidate($candidateData);
                $candidate->user_id = $actor->id;
                $candidate->status = CandidateStatus::Active;
                $candidate->photo = $storedPhotoPath;
                $candidate->save();

                $this->syncEducations($candidate, $data['educations'] ?? []);
                $this->syncExperiences($candidate, $data['experiences'] ?? []);

                $candidate->statusLogs()->create([
                    'user_id' => $actor->id,
                    'old_status' => null,
                    'new_status' => CandidateStatus::Active->value,
                    'remarks' => 'Candidate profile encoded.',
                ]);

                $candidate->load('position');

                $this->activityLogger->log(
                    'candidate.created',
                    "Encoded candidate {$candidate->full_name} for {$candidate->position->name}.",
                    $candidate,
                    $actor,
                );

                return $candidate;
            });
        } catch (Throwable $exception) {
            if ($storedPhotoPath !== null) {
                Storage::disk('local')->delete($storedPhotoPath);
            }

            throw $exception;
        }
    }

    /**
     * Update an existing candidate and synchronize educations, experiences, and photo.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws Throwable
     */
    public function update(
        Candidate $candidate,
        array $data,
        User $actor,
        ?UploadedFile $photo = null,
        bool $removePhoto = false,
        ?string $statusRemarks = null,
    ): Candidate {
        $oldPhotoPath = $candidate->photo;
        $newPhotoPath = null;

        if ($photo !== null) {
            $newPhotoPath = $photo->store('candidates', 'local');
        }

        try {
            $updated = DB::transaction(function () use (
                $candidate,
                $data,
                $actor,
                $newPhotoPath,
                $removePhoto,
                $statusRemarks,
            ): Candidate {
                $oldStatus = $candidate->status;

                $candidate->fill(Arr::only($data, [
                    'election_id',
                    'position_id',
                    'political_party_id',
                    'region_id',
                    'province_id',
                    'city_municipality_id',
                    'barangay_id',
                    'first_name',
                    'middle_name',
                    'last_name',
                    'suffix',
                    'birth_date',
                    'occupation',
                    'contact_number',
                    'contact_email',
                    'residential_address',
                    'biography',
                ]));

                if ($newPhotoPath !== null) {
                    $candidate->photo = $newPhotoPath;
                } elseif ($removePhoto) {
                    $candidate->photo = null;
                }

                if ($actor->isAdmin() && ! empty($data['status'])) {
                    $candidate->status = CandidateStatus::from($data['status']);
                }

                $candidate->save();

                $this->syncEducations($candidate, $data['educations'] ?? []);
                $this->syncExperiences($candidate, $data['experiences'] ?? []);

                if ($oldStatus !== $candidate->status) {
                    $candidate->statusLogs()->create([
                        'user_id' => $actor->id,
                        'old_status' => $oldStatus->value,
                        'new_status' => $candidate->status->value,
                        'remarks' => $statusRemarks ?: 'Candidate status updated by administrator.',
                    ]);
                }

                $this->activityLogger->log(
                    'candidate.updated',
                    "Updated candidate profile for {$candidate->full_name}.",
                    $candidate,
                    $actor,
                );

                return $candidate;
            });

            if ($oldPhotoPath !== null && ($newPhotoPath !== null || $removePhoto)) {
                Storage::disk('local')->delete($oldPhotoPath);
            }

            return $updated;
        } catch (Throwable $exception) {
            if ($newPhotoPath !== null) {
                Storage::disk('local')->delete($newPhotoPath);
            }

            throw $exception;
        }
    }

    public function softDelete(Candidate $candidate, User $actor, ?string $remarks = null): Candidate
    {
        return DB::transaction(function () use ($candidate, $actor, $remarks): Candidate {
            $oldStatus = $candidate->status->value;
            $candidate->delete();

            $candidate->statusLogs()->create([
                'user_id' => $actor->id,
                'old_status' => $oldStatus,
                'new_status' => 'soft_deleted',
                'remarks' => $remarks ?? 'Soft-deleted by administrator.',
            ]);

            $this->activityLogger->log(
                'candidate.soft_deleted',
                "Soft-deleted candidate {$candidate->full_name}.",
                $candidate,
                $actor,
            );

            return $candidate;
        });
    }

    public function restore(Candidate $candidate, User $actor, ?string $remarks = null): Candidate
    {
        return DB::transaction(function () use ($candidate, $actor, $remarks): Candidate {
            $candidate->restore();

            $candidate->statusLogs()->create([
                'user_id' => $actor->id,
                'old_status' => 'soft_deleted',
                'new_status' => $candidate->status->value,
                'remarks' => $remarks ?? 'Candidate restored by administrator.',
            ]);

            $this->activityLogger->log(
                'candidate.restored',
                "Restored soft-deleted candidate {$candidate->full_name}.",
                $candidate,
                $actor,
            );

            return $candidate;
        });
    }

    public function forceDelete(Candidate $candidate, User $actor): void
    {
        $photoPath = $candidate->photo;
        $candidateName = $candidate->full_name;
        $candidateId = $candidate->id;

        DB::transaction(function () use ($candidate, $actor, $candidateName, $candidateId): void {
            $candidate->forceDelete();

            $this->activityLogger->log(
                'candidate.force_deleted',
                "Permanently deleted candidate {$candidateName} (Record #{$candidateId}).",
                null,
                $actor,
            );
        });

        if ($photoPath !== null) {
            Storage::disk('local')->delete($photoPath);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $educations
     */
    private function syncEducations(Candidate $candidate, array $educations): void
    {
        $candidate->educations()->delete();

        $rows = [];

        foreach ($educations as $education) {
            $qualification = trim((string) ($education['qualification'] ?? ''));
            $institution = trim((string) ($education['institution'] ?? ''));

            if ($qualification === '' && $institution === '') {
                continue;
            }

            $rows[] = [
                'qualification' => $qualification,
                'field_of_study' => ! empty($education['field_of_study']) ? trim((string) $education['field_of_study']) : null,
                'institution' => $institution,
                'start_year' => ! empty($education['start_year']) ? (int) $education['start_year'] : null,
                'end_year' => ! empty($education['end_year']) ? (int) $education['end_year'] : null,
                'is_highest' => ! empty($education['is_highest']),
            ];
        }

        if ($rows !== []) {
            $candidate->educations()->createMany($rows);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $experiences
     */
    private function syncExperiences(Candidate $candidate, array $experiences): void
    {
        $candidate->experiences()->delete();

        $rows = [];

        foreach ($experiences as $experience) {
            $organization = trim((string) ($experience['organization'] ?? ''));
            $jobTitle = trim((string) ($experience['job_title'] ?? ''));

            if ($organization === '' && $jobTitle === '') {
                continue;
            }

            $isCurrent = ! empty($experience['is_current']);

            $rows[] = [
                'organization' => $organization,
                'job_title' => $jobTitle,
                'description' => ! empty($experience['description']) ? trim((string) $experience['description']) : null,
                'start_date' => ! empty($experience['start_date']) ? $experience['start_date'] : null,
                'end_date' => $isCurrent ? null : (! empty($experience['end_date']) ? $experience['end_date'] : null),
                'is_current' => $isCurrent,
            ];
        }

        if ($rows !== []) {
            $candidate->experiences()->createMany($rows);
        }
    }
}
