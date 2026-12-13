<?php

namespace App\Services;

use App\Enums\DeletionRequestStatus;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeletionRequestService
{
    public function __construct(
        private CandidateService $candidateService,
        private ActivityLogger $activityLogger,
    ) {}

    /**
     * Submit a new deletion request for a candidate while keeping the candidate active.
     *
     * @throws ValidationException
     */
    public function submitRequest(Candidate $candidate, User $requester, string $reason): CandidateDeletionRequest
    {
        return DB::transaction(function () use ($candidate, $requester, $reason): CandidateDeletionRequest {
            /** @var Candidate $lockedCandidate */
            $lockedCandidate = Candidate::withTrashed()
                ->whereKey($candidate->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCandidate->trashed()) {
                throw ValidationException::withMessages([
                    'reason' => 'This candidate record has already been deleted.',
                ]);
            }

            $hasPending = $lockedCandidate->deletionRequests()
                ->where('status', DeletionRequestStatus::Pending)
                ->exists();

            if ($hasPending) {
                throw ValidationException::withMessages([
                    'reason' => 'A pending deletion request already exists for this candidate.',
                ]);
            }

            $deletionRequest = new CandidateDeletionRequest([
                'candidate_id' => $lockedCandidate->id,
                'reason' => $reason,
            ]);
            $deletionRequest->requested_by = $requester->id;
            $deletionRequest->status = DeletionRequestStatus::Pending;
            $deletionRequest->save();

            $this->activityLogger->log(
                'deletion_request.submitted',
                "Submitted deletion request for candidate {$lockedCandidate->full_name}.",
                $deletionRequest,
                $requester,
            );

            return $deletionRequest;
        });
    }

    /**
     * Approve a pending deletion request and soft-delete the associated candidate.
     *
     * @throws ValidationException
     */
    public function approve(CandidateDeletionRequest $deletionRequest, User $admin, ?string $adminRemarks = null): CandidateDeletionRequest
    {
        return DB::transaction(function () use ($deletionRequest, $admin, $adminRemarks): CandidateDeletionRequest {
            /** @var CandidateDeletionRequest $lockedRequest */
            $lockedRequest = CandidateDeletionRequest::query()
                ->whereKey($deletionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedRequest->isPending()) {
                throw ValidationException::withMessages([
                    'admin_remarks' => 'This deletion request has already been reviewed.',
                ]);
            }

            $lockedRequest->status = DeletionRequestStatus::Approved;
            $lockedRequest->reviewed_by = $admin->id;
            $lockedRequest->admin_remarks = $adminRemarks;
            $lockedRequest->reviewed_at = now();
            $lockedRequest->save();

            $candidate = Candidate::withTrashed()->findOrFail($lockedRequest->candidate_id);

            if (! $candidate->trashed()) {
                $remarks = $adminRemarks
                    ? "Deletion request approved: {$adminRemarks}"
                    : 'Deletion request approved by administrator.';

                $this->candidateService->softDelete($candidate, $admin, $remarks);
            }

            $this->activityLogger->log(
                'deletion_request.approved',
                "Approved deletion request #{$lockedRequest->id} for candidate {$candidate->full_name}.",
                $lockedRequest,
                $admin,
            );

            return $lockedRequest;
        });
    }

    /**
     * Reject a pending deletion request while keeping the candidate active.
     *
     * @throws ValidationException
     */
    public function reject(CandidateDeletionRequest $deletionRequest, User $admin, string $adminRemarks): CandidateDeletionRequest
    {
        return DB::transaction(function () use ($deletionRequest, $admin, $adminRemarks): CandidateDeletionRequest {
            /** @var CandidateDeletionRequest $lockedRequest */
            $lockedRequest = CandidateDeletionRequest::query()
                ->whereKey($deletionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedRequest->isPending()) {
                throw ValidationException::withMessages([
                    'admin_remarks' => 'This deletion request has already been reviewed.',
                ]);
            }

            $lockedRequest->status = DeletionRequestStatus::Rejected;
            $lockedRequest->reviewed_by = $admin->id;
            $lockedRequest->admin_remarks = $adminRemarks;
            $lockedRequest->reviewed_at = now();
            $lockedRequest->save();

            $candidate = Candidate::withTrashed()->findOrFail($lockedRequest->candidate_id);

            $this->activityLogger->log(
                'deletion_request.rejected',
                "Rejected deletion request #{$lockedRequest->id} for candidate {$candidate->full_name}. Remarks: {$adminRemarks}",
                $lockedRequest,
                $admin,
            );

            return $lockedRequest;
        });
    }
}
