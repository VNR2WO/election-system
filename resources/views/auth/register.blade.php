<x-guest-layout title="Register Encoder Account">
    <div class="max-w-md w-full mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-civic-950">Create Encoder Account</h1>
            <p class="mt-1 text-sm text-slate-600">New registrations remain pending until approved by an administrator.</p>
        </div>

        @if ($registrationNotice)
            <div class="mb-5 rounded-xl border border-civic-200 bg-civic-50 px-4 py-3 text-xs text-civic-900">
                {{ $registrationNotice }}
            </div>
        @endif

        <x-flash-messages />

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password confirmation" aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                        Show
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-civic-900 text-white font-semibold text-sm hover:bg-civic-800 transition cursor-pointer">
                Submit Registration
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 text-center text-sm text-slate-600">
            Already approved?
            <a href="{{ route('login') }}" class="font-semibold text-civic-700 hover:text-civic-900">
                Sign in instead
            </a>
        </div>
    </div>
</x-guest-layout>
