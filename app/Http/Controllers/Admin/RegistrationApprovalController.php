<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectUserRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RegistrationApprovalController extends Controller
{
    use ResolvesPerPage;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $statusFilter = (string) $request->string('status', UserStatus::Pending->value);

        $registrations = User::query()
            ->regularUsers()
            ->with('reviewer:id,name')
            ->when(
                in_array($statusFilter, ['pending', 'approved', 'rejected'], true),
                fn ($query) => $query->where('status', $statusFilter),
            )
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $counts = [
            'pending' => User::query()->regularUsers()->where('status', UserStatus::Pending)->count(),
            'approved' => User::query()->regularUsers()->where('status', UserStatus::Approved)->count(),
            'rejected' => User::query()->regularUsers()->where('status', UserStatus::Rejected)->count(),
        ];

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function approve(Request $request, User $user, AuthService $authService): RedirectResponse
    {
        Gate::authorize('approve', $user);

        $authService->approveUser($user, $request->user());

        return redirect()
            ->route('admin.registrations.index', ['status' => 'pending'])
            ->with('status', "Account for {$user->name} has been approved.");
    }

    public function reject(RejectUserRequest $request, User $user, AuthService $authService): RedirectResponse
    {
        Gate::authorize('reject', $user);

        $authService->rejectUser(
            $user,
            $request->user(),
            $request->validated('rejection_reason'),
        );

        return redirect()
            ->route('admin.registrations.index', ['status' => 'pending'])
            ->with('status', "Registration for {$user->name} has been rejected.");
    }
}
