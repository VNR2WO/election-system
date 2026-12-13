<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Philippine Election Candidate Management System' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/election-system-logo.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 flex flex-col">
    <div class="h-1.5 w-full bg-gradient-to-r from-civic-800 via-sun-500 to-flag-red"></div>

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/election-system-logo.png') }}"
                     alt="Election Management System logo"
                     class="w-10 h-10 rounded-full object-cover shadow-sm shrink-0">
                <div>
                    <div class="font-semibold text-civic-950 leading-tight">Philippine Election CMS</div>
                    <div class="text-xs text-slate-500">Nationwide Candidate Registry</div>
                </div>
            </a>

            <nav class="flex items-center gap-3 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white hover:bg-civic-800 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-slate-700 hover:bg-slate-100 transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white hover:bg-civic-800 transition">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    <footer class="py-5 px-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
            <span>Republic of the Philippines &bull; Nationwide Election Candidate Management System</span>
            <span aria-hidden="true">&bull;</span>
            <a href="{{ route('privacy-policy') }}" class="font-medium text-civic-700 hover:text-civic-900 hover:underline">
                Privacy Policy
            </a>
        </div>
    </footer>
</body>
</html>
