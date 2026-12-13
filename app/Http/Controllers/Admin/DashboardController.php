<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DeletionRequestStatus;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Models\Election;
use App\Models\Position;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalCandidates = Candidate::query()->count();
        $trashedCandidatesCount = Candidate::onlyTrashed()->count();
        $totalUsers = User::query()->count();
        $pendingRegistrations = User::query()->where('status', UserStatus::Pending)->count();
        $pendingDeletionRequests = CandidateDeletionRequest::query()
            ->where('status', DeletionRequestStatus::Pending)
            ->count();

        $candidatesByElection = Election::query()
            ->withCount('candidates')
            ->orderByDesc('election_date')
            ->get(['id', 'name', 'election_date', 'status']);

        $candidatesByPosition = Position::query()
            ->withCount('candidates')
            ->orderByDesc('candidates_count')
            ->orderBy('id')
            ->get(['id', 'name', 'level']);

        $recentActivities = ActivityLog::query()
            ->with('user:id,name,role')
            ->latest('created_at')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'totalCandidates' => $totalCandidates,
            'trashedCandidatesCount' => $trashedCandidatesCount,
            'totalUsers' => $totalUsers,
            'pendingRegistrations' => $pendingRegistrations,
            'pendingDeletionRequests' => $pendingDeletionRequests,
            'candidatesByElection' => $candidatesByElection,
            'candidatesByPosition' => $candidatesByPosition,
            'recentActivities' => $recentActivities,
        ]);
    }
}
