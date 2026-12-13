<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CandidateStatus;
use App\Http\Controllers\Concerns\LoadsCandidateFormOptions;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateRequest;
use App\Http\Requests\Candidate\UpdateCandidateRequest;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Region;
use App\Services\CandidateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CandidateController extends Controller
{
    use LoadsCandidateFormOptions;
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Candidate::class);

        $search = trim((string) $request->string('search'));
        $electionId = $request->integer('election_id');
        $positionId = $request->integer('position_id');
        $regionId = $request->integer('region_id');
        $status = trim((string) $request->string('status'));
        $trashed = (string) $request->string('trashed', 'active');

        $query = Candidate::query()
            ->with([
                'user:id,name,email',
                'election:id,name',
                'position:id,name,level',
                'politicalParty:id,name,abbreviation',
                'region:id,name',
                'province:id,name',
                'cityMunicipality:id,name,type',
                'barangay:id,name',
                'pendingDeletionRequest:id,candidate_id,status,created_at',
            ]);

        if ($trashed === 'trashed') {
            $query->onlyTrashed();
        } elseif ($trashed === 'all') {
            $query->withTrashed();
        }

        $candidates = $query
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($subQuery) use ($search): void {
                    $subQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('occupation', 'like', "%{$search}%");
                });
            })
            ->when($electionId > 0, fn ($q) => $q->where('election_id', $electionId))
            ->when($positionId > 0, fn ($q) => $q->where('position_id', $positionId))
            ->when($regionId > 0, fn ($q) => $q->where('region_id', $regionId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.candidates.index', [
            'candidates' => $candidates,
            'elections' => Election::query()->orderByDesc('election_date')->get(['id', 'name']),
            'positions' => Position::query()->orderBy('id')->get(['id', 'name']),
            'regions' => Region::query()->orderBy('code')->get(['id', 'name']),
            'statuses' => CandidateStatus::cases(),
            'trashedFilter' => $trashed,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Candidate::class);

        return view('admin.candidates.create', $this->formOptions($request));
    }

    public function store(StoreCandidateRequest $request, CandidateService $candidateService): RedirectResponse
    {
        $candidate = $candidateService->create(
            $request->validated(),
            $request->user(),
            $request->file('photo'),
        );

        return redirect()
            ->route('admin.candidates.show', $candidate)
            ->with('status', "Candidate {$candidate->full_name} has been created successfully.");
    }

    public function show(Candidate $candidate): View
    {
        Gate::authorize('view', $candidate);

        $candidate->load([
            'user:id,name,email',
            'election',
            'position',
            'politicalParty',
            'region',
            'province',
            'cityMunicipality',
            'barangay',
            'educations',
            'experiences',
            'pendingDeletionRequest',
            'deletionRequests.requester:id,name',
            'deletionRequests.reviewer:id,name',
            'statusLogs.user:id,name',
        ]);

        return view('admin.candidates.show', [
            'candidate' => $candidate,
        ]);
    }

    public function edit(Request $request, Candidate $candidate): View
    {
        Gate::authorize('update', $candidate);

        $candidate->load(['educations', 'experiences']);

        return view('admin.candidates.edit', array_merge(
            [
                'candidate' => $candidate,
                'statuses' => CandidateStatus::cases(),
            ],
            $this->formOptions($request, $candidate),
        ));
    }

    public function update(
        UpdateCandidateRequest $request,
        Candidate $candidate,
        CandidateService $candidateService,
    ): RedirectResponse {
        $updated = $candidateService->update(
            $candidate,
            $request->validated(),
            $request->user(),
            $request->file('photo'),
            $request->boolean('remove_photo'),
            $request->input('status_remarks'),
        );

        return redirect()
            ->route('admin.candidates.show', $updated)
            ->with('status', "Candidate {$updated->full_name} has been updated.");
    }

    public function destroy(Candidate $candidate, CandidateService $candidateService, Request $request): RedirectResponse
    {
        Gate::authorize('delete', $candidate);

        $candidateService->softDelete($candidate, $request->user());

        return redirect()
            ->route('admin.candidates.index')
            ->with('status', "Candidate {$candidate->full_name} has been soft-deleted.");
    }

    public function restore(Candidate $candidate, CandidateService $candidateService, Request $request): RedirectResponse
    {
        Gate::authorize('restore', $candidate);

        $candidateService->restore($candidate, $request->user());

        return redirect()
            ->route('admin.candidates.show', $candidate)
            ->with('status', "Candidate {$candidate->full_name} has been restored.");
    }

    public function forceDelete(Candidate $candidate, CandidateService $candidateService, Request $request): RedirectResponse
    {
        Gate::authorize('forceDelete', $candidate);

        $name = $candidate->full_name;
        $candidateService->forceDelete($candidate, $request->user());

        return redirect()
            ->route('admin.candidates.index', ['trashed' => 'trashed'])
            ->with('status', "Candidate {$name} has been permanently deleted.");
    }
}
