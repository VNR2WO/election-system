<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DeletionRequestStatus;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\ReviewDeletionRequest;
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

        $statusFilter = (string) $request->string('status', 'pending');

        $requests = CandidateDeletionRequest::query()
            ->with([
                'candidate' => fn ($query) => $query->withTrashed()->with(['election:id,name', 'position:id,name', 'region:id,name']),
                'requester:id,name,email',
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
            'pending' => CandidateDeletionRequest::query()->where('status', DeletionRequestStatus::Pending)->count(),
            'approved' => CandidateDeletionRequest::query()->where('status', DeletionRequestStatus::Approved)->count(),
            'rejected' => CandidateDeletionRequest::query()->where('status', DeletionRequestStatus::Rejected)->count(),
            'all' => CandidateDeletionRequest::query()->count(),
        ];

        return view('admin.deletion-requests.index', [
            'deletionRequests' => $requests,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function show(CandidateDeletionRequest $deletionRequest): View
    {
        Gate::authorize('view', $deletionRequest);

        $deletionRequest->load([
            'candidate' => fn ($query) => $query->withTrashed()->with([
                'election',
                'position',
                'politicalParty',
                'region',
                'province',
                'cityMunicipality',
                'barangay',
                'user:id,name,email',
            ]),
            'requester:id,name,email',
            'reviewer:id,name',
        ]);

        return view('admin.deletion-requests.show', [
            'deletionRequest' => $deletionRequest,
        ]);
    }

    public function approve(
        ReviewDeletionRequest $request,
        CandidateDeletionRequest $deletionRequest,
        DeletionRequestService $deletionRequestService,
    ): RedirectResponse {
        Gate::authorize('approve', $deletionRequest);

        $deletionRequestService->approve(
            $deletionRequest,
            $request->user(),
            $request->validated('admin_remarks'),
        );

        return redirect()
            ->route('admin.deletion-requests.index', ['status' => 'pending'])
            ->with('status', 'Deletion request approved and candidate has been soft-deleted.');
    }

    public function reject(
        ReviewDeletionRequest $request,
        CandidateDeletionRequest $deletionRequest,
        DeletionRequestService $deletionRequestService,
    ): RedirectResponse {
        Gate::authorize('reject', $deletionRequest);

        $deletionRequestService->reject(
            $deletionRequest,
            $request->user(),
            $request->validated('admin_remarks'),
        );

        return redirect()
            ->route('admin.deletion-requests.index', ['status' => 'pending'])
            ->with('status', 'Deletion request rejected. Candidate remains active.');
    }
}
