<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePoliticalPartyRequest;
use App\Http\Requests\Admin\UpdatePoliticalPartyRequest;
use App\Models\PoliticalParty;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PoliticalPartyController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', PoliticalParty::class);

        $parties = PoliticalParty::query()
            ->withCount('candidates')
            ->orderBy('name')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.political-parties.index', [
            'parties' => $parties,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', PoliticalParty::class);

        return view('admin.political-parties.create');
    }

    public function store(StorePoliticalPartyRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('create', PoliticalParty::class);

        $party = PoliticalParty::query()->create($request->validated());

        $activityLogger->log(
            'party.created',
            "Created political party: {$party->name}.",
            $party,
            $request->user(),
        );

        return redirect()
            ->route('admin.political-parties.index')
            ->with('status', "Political party \"{$party->name}\" created successfully.");
    }

    public function edit(PoliticalParty $politicalParty): View
    {
        Gate::authorize('update', $politicalParty);

        return view('admin.political-parties.edit', [
            'party' => $politicalParty,
        ]);
    }

    public function update(
        UpdatePoliticalPartyRequest $request,
        PoliticalParty $politicalParty,
        ActivityLogger $activityLogger,
    ): RedirectResponse {
        Gate::authorize('update', $politicalParty);

        $politicalParty->update($request->validated());

        $activityLogger->log(
            'party.updated',
            "Updated political party: {$politicalParty->name}.",
            $politicalParty,
            $request->user(),
        );

        return redirect()
            ->route('admin.political-parties.index')
            ->with('status', "Political party \"{$politicalParty->name}\" updated successfully.");
    }

    public function destroy(PoliticalParty $politicalParty, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('delete', $politicalParty);

        if ($politicalParty->candidates()->withTrashed()->exists()) {
            return back()->withErrors([
                'political_party' => "Cannot delete \"{$politicalParty->name}\" because candidates are currently linked to it.",
            ]);
        }

        $name = $politicalParty->name;
        $id = $politicalParty->id;
        $politicalParty->delete();

        $activityLogger->log(
            'party.deleted',
            "Deleted political party: {$name} (ID #{$id}).",
        );

        return redirect()
            ->route('admin.political-parties.index')
            ->with('status', "Political party \"{$name}\" deleted.");
    }
}
