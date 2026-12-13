<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} &mdash; PH Election CMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/election-system-logo.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    @php
        $authUser = auth()->user();
        $isAdmin = $authUser?->isAdmin() ?? false;

        $navGroups = $isAdmin
            ? [
                [
                    'label' => 'Overview',
                    'links' => [
                        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
                    ],
                ],
                [
                    'label' => 'Election Management',
                    'links' => [
                        ['route' => 'admin.candidates.index', 'active' => 'admin.candidates.*', 'label' => 'Candidates', 'icon' => 'candidates'],
                        ['route' => 'admin.elections.index', 'active' => 'admin.elections.*', 'label' => 'Elections', 'icon' => 'elections'],
                        ['route' => 'admin.positions.index', 'active' => 'admin.positions.*', 'label' => 'Positions', 'icon' => 'positions'],
                        ['route' => 'admin.political-parties.index', 'active' => 'admin.political-parties.*', 'label' => 'Political Parties', 'icon' => 'parties'],
                    ],
                ],
                [
                    'label' => 'Access & Requests',
                    'links' => [
                        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Users', 'icon' => 'users'],
                        ['route' => 'admin.registrations.index', 'active' => 'admin.registrations.*', 'label' => 'Registration Approvals', 'icon' => 'approvals'],
                        ['route' => 'admin.deletion-requests.index', 'active' => 'admin.deletion-requests.*', 'label' => 'Deletion Requests', 'icon' => 'deletions'],
                    ],
                ],
                [
                    'label' => 'System',
                    'links' => [
                        ['route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*', 'label' => 'Activity Logs', 'icon' => 'logs'],
                        ['route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'label' => 'Settings', 'icon' => 'settings'],
                        ['route' => 'admin.profile.edit', 'active' => 'admin.profile.*', 'label' => 'My Profile', 'icon' => 'profile'],
                    ],
                ],
            ]
            : [
                [
                    'label' => 'Overview',
                    'links' => [
                        ['route' => 'user.dashboard', 'active' => 'user.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
                    ],
                ],
                [
                    'label' => 'Candidate Management',
                    'links' => [
                        ['route' => 'user.candidates.index', 'active' => ['user.candidates.index', 'user.candidates.show', 'user.candidates.edit'], 'label' => 'My Candidates', 'icon' => 'candidates'],
                        ['route' => 'user.candidates.create', 'active' => 'user.candidates.create', 'label' => 'Encode Candidate', 'icon' => 'encode'],
                    ],
                ],
                [
                    'label' => 'Requests',
                    'links' => [
                        ['route' => 'user.deletion-requests.index', 'active' => 'user.deletion-requests.*', 'label' => 'Deletion Requests', 'icon' => 'deletions'],
                    ],
                ],
                [
                    'label' => 'Account',
                    'links' => [
                        ['route' => 'user.profile.edit', 'active' => 'user.profile.*', 'label' => 'My Profile', 'icon' => 'profile'],
                    ],
                ],
            ];
    @endphp

    <div id="sidebar-backdrop" data-sidebar-close class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    <div class="min-h-screen flex">
        <aside id="app-sidebar"
               data-collapsed="true"
               class="fixed inset-y-0 left-0 z-40 w-64 lg:w-20 bg-civic-950 text-slate-100 flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-all duration-200 shrink-0">
            <div class="h-1.5 bg-gradient-to-r from-civic-600 via-sun-400 to-flag-red shrink-0"></div>

            <button type="button"
                    data-sidebar-collapse
                    aria-expanded="false"
                    aria-label="Toggle sidebar labels"
                    title="Expand sidebar"
                    class="hidden lg:flex items-center justify-center absolute -right-3.5 top-5 z-50 w-7 h-7 rounded-full bg-civic-900 border border-civic-600 text-slate-100 shadow-md hover:bg-civic-700 transition cursor-pointer">
                <svg data-sidebar-arrow class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                </svg>
            </button>

            <div data-sidebar-header class="px-5 lg:px-3 py-4 border-b border-white/10 flex items-center justify-between lg:justify-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0" title="Election Registry">
                    <img src="{{ asset('images/election-system-logo.png') }}"
                         alt="Election Management System logo"
                         class="w-9 h-9 rounded-full object-cover shrink-0">
                    <div data-sidebar-text class="lg:hidden min-w-0">
                        <div class="font-semibold text-white text-sm leading-tight truncate">Election Registry</div>
                        <div class="text-[11px] text-slate-300 truncate">{{ $isAdmin ? 'Admin Portal' : 'Encoder Portal' }}</div>
                    </div>
                </a>
                <button type="button" data-sidebar-close class="lg:hidden text-slate-300 hover:text-white p-1" aria-label="Close navigation">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
                @foreach ($navGroups as $group)
                    <div class="space-y-1">
                        <div data-sidebar-text class="lg:hidden px-3 pb-1 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                            {{ $group['label'] }}
                        </div>

                        @foreach ($group['links'] as $link)
                            @php $isActive = request()->routeIs($link['active']); @endphp
                            <a href="{{ route($link['route']) }}"
                               data-sidebar-link
                               title="{{ $link['label'] }}"
                               aria-label="{{ $link['label'] }}"
                               class="flex items-center gap-3 px-3 lg:px-0 lg:justify-center py-2.5 rounded-lg font-medium transition {{ $isActive ? 'bg-civic-700 text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-sidebar-icon :name="$link['icon']" />
                                <span data-sidebar-text class="lg:hidden truncate">{{ $link['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="p-3 border-t border-white/10 bg-civic-900/60">
                <div data-sidebar-user class="flex items-center gap-3 lg:justify-center" title="{{ $authUser->name }} ({{ $authUser->role->label() }})">
                    <img src="{{ route($isAdmin ? 'admin.profile.photo' : 'user.profile.photo') }}"
                         alt="{{ $authUser->name }}"
                         class="w-9 h-9 rounded-full object-cover shrink-0">
                    <div data-sidebar-text class="lg:hidden min-w-0 flex-1">
                        <div class="text-sm font-medium text-white truncate">{{ $authUser->name }}</div>
                        <div class="text-xs text-slate-300 truncate">{{ $authUser->role->label() }}</div>
                    </div>
                </div>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="button"
                            data-sidebar-logout
                            data-logout-open
                            title="Sign Out"
                            aria-label="Sign Out"
                            class="w-full py-2 px-3 lg:px-0 rounded-md text-xs font-medium text-slate-200 bg-white/10 hover:bg-white/20 transition cursor-pointer flex items-center justify-center gap-2">
                        <x-sidebar-icon name="logout" size="w-4 h-4" />
                        <span data-sidebar-text class="lg:hidden">Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <dialog id="logout-confirmation"
                aria-labelledby="logout-confirmation-title"
                aria-describedby="logout-confirmation-description"
                class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/50">
            <div class="p-6">
                <h2 id="logout-confirmation-title" class="text-lg font-semibold">Sign out?</h2>
                <p id="logout-confirmation-description" class="mt-2 text-sm text-slate-600">
                    Are you sure you want to sign out of your account?
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <form method="dialog">
                        <button type="submit" autofocus class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Cancel
                        </button>
                    </form>
                    <button type="submit"
                            form="logout-form"
                            class="rounded-lg bg-civic-800 px-4 py-2 text-sm font-semibold text-white hover:bg-civic-700 transition cursor-pointer">
                        Sign out
                    </button>
                </div>
            </div>
        </dialog>

        <dialog id="table-delete-confirmation"
                aria-labelledby="table-delete-confirmation-title"
                aria-describedby="table-delete-confirmation-message"
                class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/50">
            <div class="p-6">
                <h2 id="table-delete-confirmation-title" data-confirmation-title class="text-lg font-semibold"></h2>
                <p id="table-delete-confirmation-message" data-confirmation-message class="mt-2 text-sm text-slate-600"></p>
                <div class="mt-6 flex justify-end gap-3">
                    <form method="dialog">
                        <button type="submit" autofocus class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Cancel
                        </button>
                    </form>
                    <button type="button" data-confirmation-submit class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 transition cursor-pointer"></button>
                </div>
            </div>
        </dialog>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" data-sidebar-open class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Open navigation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-semibold text-slate-900 truncate">{{ $heading ?? ($title ?? 'Dashboard') }}</h1>
                </div>
                <div class="flex items-center gap-3 text-xs sm:text-sm text-slate-600">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-civic-50 text-civic-800 font-medium border border-civic-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ $authUser->role->label() }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <x-flash-messages />
                {{ $slot }}
            </main>

            <footer class="px-4 py-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
                <span>Republic of the Philippines &bull; Election Management System</span>
                <span aria-hidden="true">&bull;</span>
                <a href="{{ route('privacy-policy') }}" class="font-medium text-civic-700 hover:text-civic-900 hover:underline">
                    Privacy Policy
                </a>
            </footer>
        </div>
    </div>
</body>
</html>
