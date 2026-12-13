<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            $request->file('photo'),
            $request->boolean('remove_photo'),
        );

        $profileRoute = $request->user()->isAdmin()
            ? 'admin.profile.edit'
            : 'user.profile.edit';

        return redirect()
            ->route($profileRoute)
            ->with('status', 'Your profile has been updated.');
    }

    public function photo(Request $request): StreamedResponse
    {
        $user = $request->user();
        $photoPath = $user->photo && Storage::disk('local')->exists($user->photo)
            ? $user->photo
            : 'users/default-avatar.svg';

        if (! Storage::disk('local')->exists($photoPath)) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $photoPath,
            null,
            ['X-Content-Type-Options' => 'nosniff'],
        );
    }
}
