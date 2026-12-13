<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PositionLevel;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePositionRequest;
use App\Http\Requests\Admin\UpdatePositionRequest;
use App\Models\Position;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PositionController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Position::class);

        $positions = Position::query()
            ->withCount('candidates')
            ->orderBy('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.positions.index', [
            'positions' => $positions,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Position::class);

        return view('admin.positions.create', [
            'levels' => PositionLevel::cases(),
        ]);
    }

    public function store(StorePositionRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('create', Position::class);

        $position = Position::query()->create($request->validated());

        $activityLogger->log(
            'position.created',
            "Added election position: {$position->name} ({$position->level->label()}).",
            $position,
            $request->user(),
        );

        return redirect()
            ->route('admin.positions.index')
            ->with('status', "Position \"{$position->name}\" added successfully.");
    }

    public function edit(Position $position): View
    {
        Gate::authorize('update', $position);

        return view('admin.positions.edit', [
            'position' => $position,
            'levels' => PositionLevel::cases(),
        ]);
    }

    public function update(
        UpdatePositionRequest $request,
        Position $position,
        ActivityLogger $activityLogger,
    ): RedirectResponse {
        Gate::authorize('update', $position);

        $position->update($request->validated());

        $activityLogger->log(
            'position.updated',
            "Updated election position: {$position->name} ({$position->level->label()}).",
            $position,
            $request->user(),
        );

        return redirect()
            ->route('admin.positions.index')
            ->with('status', "Position \"{$position->name}\" updated successfully.");
    }

    public function destroy(Position $position, ActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('delete', $position);

        if ($position->candidates()->withTrashed()->exists()) {
            return back()->withErrors([
                'position' => "Cannot delete \"{$position->name}\" because candidate records reference this position.",
            ]);
        }

        $name = $position->name;
        $id = $position->id;
        $position->delete();

        $activityLogger->log(
            'position.deleted',
            "Deleted election position: {$name} (ID #{$id}).",
        );

        return redirect()
            ->route('admin.positions.index')
            ->with('status', "Position \"{$name}\" deleted.");
    }
}
