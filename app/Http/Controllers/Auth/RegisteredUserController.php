<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Setting;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'registrationNotice' => Setting::getValue('registration_notice'),
        ]);
    }

    public function store(RegisterRequest $request, AuthService $authService): RedirectResponse
    {
        $authService->register(
            $request->safe()->only(['name', 'email', 'password']),
            $request->file('photo'),
        );

        return redirect()
            ->route('login')
            ->with('status', 'Your registration has been submitted and is pending administrator approval. You may log in once approved.');
    }
}
