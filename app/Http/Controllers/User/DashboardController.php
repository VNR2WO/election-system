<?php

namespace App\Http\Controllers\User;

use App\Enums\DeletionRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $myCandidatesCount = Candidate::query()->ownedBy($user)->count();

        $deletionCounts = CandidateDeletionRequest::query()
            ->where('requested_by', $user->id)
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $recentCandidates = Candidate::query()
            ->ownedBy($user)
            ->with([
                'election:id,name',
                'position:id,name,level',
                'politicalParty:id,name,abbreviation',
                'region:id,name',
                'pendingDeletionRequest:id,candidate_id,status',
            ])
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $recentDeletionRequests = CandidateDeletionRequest::query()
            ->where('requested_by', $user->id)
            ->with([
                'candidate' => fn ($query) => $query->withTrashed()->select(['id', 'first_name', 'middle_name', 'last_name', 'suffix', 'deleted_at']),
                'reviewer:id,name',
            ])
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('user.dashboard', [
            'myCandidatesCount' => $myCandidatesCount,
            'pendingDeletionCount' => (int) ($deletionCounts[DeletionRequestStatus::Pending->value] ?? 0),
            'approvedDeletionCount' => (int) ($deletionCounts[DeletionRequestStatus::Approved->value] ?? 0),
            'rejectedDeletionCount' => (int) ($deletionCounts[DeletionRequestStatus::Rejected->value] ?? 0),
            'recentCandidates' => $recentCandidates,
            'recentDeletionRequests' => $recentDeletionRequests,
        ]);
    }
}
