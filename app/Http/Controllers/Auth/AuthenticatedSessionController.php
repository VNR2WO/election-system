<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * @throws ValidationException
     */
    public function store(LoginRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isApproved()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = match ($user->status) {
                UserStatus::Pending => 'Your account is currently pending administrator approval. Please wait for verification before logging in.',
                UserStatus::Rejected => 'Your account registration was rejected.'.($user->rejection_reason ? " Remarks: {$user->rejection_reason}" : ''),
                UserStatus::Inactive => 'Your account is currently inactive. Please contact an administrator.',
                default => 'Your account is not authorized to sign in.',
            };

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        $request->session()->regenerate();

        $activityLogger->log(
            'user.login',
            "User {$user->name} ({$user->email}) signed in.",
            $user,
            $user,
        );

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    }

    public function destroy(Request $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $user = $request->user();

        if ($user instanceof User) {
            $activityLogger->log(
                'user.logout',
                "User {$user->name} ({$user->email}) signed out.",
                $user,
                $user,
            );
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
