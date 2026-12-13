<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->string('search'));
        $roleFilter = (string) $request->string('role', '');
        $statusFilter = (string) $request->string('status', '');

        $users = User::query()
            ->with('reviewer:id,name')
            ->withCount('candidates')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', fn ($query) => $query->where('role', $roleFilter))
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'statuses' => UserStatus::cases(),
        ]);
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.edit', [
            'managedUser' => $user->load('reviewer:id,name'),
            'roles' => UserRole::cases(),
            'statuses' => UserStatus::cases(),
        ]);
    }

    public function update(
        UpdateUserRequest $request,
        User $user,
        AuthService $authService,
    ): RedirectResponse {
        Gate::authorize('update', $user);

        $authService->updateUser($user, $request->validated(), $request->user());

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Account for {$user->name} has been updated.");
    }

    public function deactivate(Request $request, User $user, AuthService $authService): RedirectResponse
    {
        Gate::authorize('deactivate', $user);

        if ($user->isInactive()) {
            return redirect()
                ->route('admin.users.index')
                ->with('status', "Account for {$user->name} is already inactive.");
        }

        $authService->deactivateUser($user, $request->user());

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Account for {$user->name} has been deactivated.");
    }
}
