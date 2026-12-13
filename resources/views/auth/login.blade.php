<x-guest-layout title="Sign In">
    <div class="max-w-md w-full mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-civic-950">Sign In</h1>
            <p class="mt-1 text-sm text-slate-600">Access your approved administrator or encoder portal.</p>
        </div>

        <x-flash-messages />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                        Show
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-civic-800 focus:ring-civic-700">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-civic-900 text-white font-semibold text-sm hover:bg-civic-800 transition cursor-pointer">
                Sign In
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 text-center text-sm text-slate-600">
            Need an encoder account?
            <a href="{{ route('register') }}" class="font-semibold text-civic-700 hover:text-civic-900">
                Register here
            </a>
        </div>
    </div>
</x-guest-layout>
