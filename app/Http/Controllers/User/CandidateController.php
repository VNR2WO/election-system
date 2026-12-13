<?php

namespace App\Http\Controllers\User;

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

        $candidates = Candidate::query()
            ->ownedBy($request->user())
            ->with([
                'election:id,name',
                'position:id,name,level',
                'politicalParty:id,name,abbreviation',
                'region:id,name',
                'province:id,name',
                'cityMunicipality:id,name,type',
                'barangay:id,name',
                'pendingDeletionRequest:id,candidate_id,status,created_at',
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('occupation', 'like', "%{$search}%");
                });
            })
            ->when($electionId > 0, fn ($query) => $query->where('election_id', $electionId))
            ->when($positionId > 0, fn ($query) => $query->where('position_id', $positionId))
            ->when($regionId > 0, fn ($query) => $query->where('region_id', $regionId))
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('user.candidates.index', [
            'candidates' => $candidates,
            'elections' => Election::query()->orderByDesc('election_date')->get(['id', 'name']),
            'positions' => Position::query()->orderBy('id')->get(['id', 'name']),
            'regions' => Region::query()->orderBy('code')->get(['id', 'name']),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Candidate::class);

        return view('user.candidates.create', $this->formOptions($request));
    }

    public function store(StoreCandidateRequest $request, CandidateService $candidateService): RedirectResponse
    {
        $candidate = $candidateService->create(
            $request->validated(),
            $request->user(),
            $request->file('photo'),
        );

        return redirect()
            ->route('user.candidates.show', $candidate)
            ->with('status', "Candidate {$candidate->full_name} has been encoded successfully.");
    }

    public function show(Candidate $candidate): View
    {
        Gate::authorize('view', $candidate);

        $candidate->load([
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
            'deletionRequests.reviewer:id,name',
            'statusLogs.user:id,name',
        ]);

        return view('user.candidates.show', [
            'candidate' => $candidate,
        ]);
    }

    public function edit(Request $request, Candidate $candidate): View
    {
        Gate::authorize('update', $candidate);

        $candidate->load(['educations', 'experiences']);

        return view('user.candidates.edit', array_merge(
            ['candidate' => $candidate],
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
        );

        return redirect()
            ->route('user.candidates.show', $updated)
            ->with('status', "Candidate {$updated->full_name} has been updated.");
    }
}
