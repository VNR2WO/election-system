<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('user.profile.edit', [
            'user' => $request->user()->load('reviewer:id,name'),
        ]);
    }

    public function update(UpdateProfileRequest $request, AuthService $authService): RedirectResponse
    {
        $authService->updateProfile(
            $request->user(),
            $request->safe()->only(['name', 'email', 'password']),
        );

        return redirect()
            ->route('user.profile.edit')
            ->with('status', 'Your profile has been updated.');
    }
}
