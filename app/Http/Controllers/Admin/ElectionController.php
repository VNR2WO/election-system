<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ElectionStatus;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreElectionRequest;
use App\Http\Requests\Admin\UpdateElectionRequest;
use App\Models\Election;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ElectionController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Election::class);

        $elections = Election::query()
            ->withCount('candidates')
            ->orderByDesc('election_date')
            ->orderByDesc('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.elections.index', [
            'elections' => $elections,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Election::class);

        return view('admin.elections.create', [
            'statuses' => ElectionStatus::cases(),
        ]);
    }

    public function store(StoreElectionRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('create', Election::class);

        $election = Election::query()->create($request->validated());

        $activityLogger->log(
            'election.created',
            "Created election: {$election->name}.",
            $election,
            $request->user(),
        );

        return redirect()
            ->route('admin.elections.index')
            ->with('status', "Election \"{$election->name}\" created successfully.");
    }

    public function edit(Election $election): View
    {
        Gate::authorize('update', $election);

        return view('admin.elections.edit', [
            'election' => $election,
            'statuses' => ElectionStatus::cases(),
        ]);
    }

    public function update(
        UpdateElectionRequest $request,
        Election $election,
        ActivityLogger $activityLogger,
    ): RedirectResponse {
        Gate::authorize('update', $election);

        $election->update($request->validated());

        $activityLogger->log(
            'election.updated',
            "Updated election: {$election->name}.",
            $election,
            $request->user(),
        );

        return redirect()
            ->route('admin.elections.index')
            ->with('status', "Election \"{$election->name}\" updated successfully.");
    }

    public function destroy(Election $election, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('delete', $election);

        if ($election->candidates()->withTrashed()->exists()) {
            return back()->withErrors([
                'election' => "Cannot delete \"{$election->name}\" because it already has candidate records.",
            ]);
        }

        $name = $election->name;
        $id = $election->id;
        $election->delete();

        $activityLogger->log(
            'election.deleted',
            "Deleted election: {$name} (ID #{$id}).",
        );

        return redirect()
            ->route('admin.elections.index')
            ->with('status', "Election \"{$name}\" deleted.");
    }
}
