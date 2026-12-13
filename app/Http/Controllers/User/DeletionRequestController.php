<?php

namespace App\Http\Controllers\User;

use App\Enums\DeletionRequestStatus;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreDeletionRequest;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Services\DeletionRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DeletionRequestController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', CandidateDeletionRequest::class);

        $statusFilter = (string) $request->string('status', 'all');

        $requests = CandidateDeletionRequest::query()
            ->where('requested_by', $request->user()->id)
            ->with([
                'candidate' => fn ($query) => $query->withTrashed()->with(['election:id,name', 'position:id,name']),
                'reviewer:id,name',
            ])
            ->when(
                in_array($statusFilter, ['pending', 'approved', 'rejected'], true),
                fn ($query) => $query->where('status', $statusFilter),
            )
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $counts = [
            'all' => CandidateDeletionRequest::query()->where('requested_by', $request->user()->id)->count(),
            'pending' => CandidateDeletionRequest::query()->where('requested_by', $request->user()->id)->where('status', DeletionRequestStatus::Pending)->count(),
            'approved' => CandidateDeletionRequest::query()->where('requested_by', $request->user()->id)->where('status', DeletionRequestStatus::Approved)->count(),
            'rejected' => CandidateDeletionRequest::query()->where('requested_by', $request->user()->id)->where('status', DeletionRequestStatus::Rejected)->count(),
        ];

        return view('user.deletion-requests.index', [
            'deletionRequests' => $requests,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function store(
        StoreDeletionRequest $request,
        Candidate $candidate,
        DeletionRequestService $deletionRequestService,
    ): RedirectResponse {
        $deletionRequestService->submitRequest(
            $candidate,
            $request->user(),
            $request->validated('reason'),
        );

        return redirect()
            ->route('user.candidates.show', $candidate)
            ->with('status', 'Your deletion request has been submitted for administrator review. The candidate remains active until approved.');
    }
}
