@props(['name', 'size' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => "{$size} shrink-0"]) }} fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="8" height="8" rx="1.5" />
            <rect x="13" y="3" width="8" height="5" rx="1.5" />
            <rect x="13" y="10" width="8" height="11" rx="1.5" />
            <rect x="3" y="13" width="8" height="8" rx="1.5" />
            @break

        @case('candidates')
            <circle cx="9" cy="8" r="3.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19.5c0-3 2.7-5 6-5s6 2 6 5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11h5m-5 4h5" />
            @break

        @case('encode')
            <circle cx="10" cy="8" r="3.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19.5c0-3 3.1-5 7-5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.5 13v6m-3-3h6" />
            @break

        @case('elections')
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4m8-4v4M3 10h18" />
            <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 15 1.8 1.8 3.5-3.6" />
            @break

        @case('positions')
            <circle cx="12" cy="8.5" r="4.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5 7 21l5-2.5L17 21l-1.5-8.5" />
            @break

        @case('parties')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 4v17" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h12l-2.5 4L17 13H5" />
            @break

        @case('users')
            <circle cx="9" cy="8" r="3" />
            <circle cx="16.5" cy="9" r="2.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 14.5c2.2 0 4.5 1.2 4.5 3.5" />
            @break

        @case('approvals')
            <circle cx="10" cy="8" r="3.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19.5c0-3 3.1-5 7-5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="m14.5 16.5 2 2 4-4" />
            @break

        @case('deletions')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7V4.5h6V7" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 7l1 13h9l1-13" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v5m4-5v5" />
            @break

        @case('logs')
            <rect x="4" y="3.5" width="16" height="17" rx="2" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8.5h8M8 12.5h8M8 16.5h5" />
            @break

        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.5m0 13V21M3 12h2.5m13 0H21m-2.6-6.4-1.8 1.8m-9.2 9.2-1.8 1.8m0-12.8 1.8 1.8m9.2 9.2 1.8 1.8" />
            @break

        @case('profile')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="9.5" r="2.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 17.5c1.1-2 2.7-3 4.5-3s3.4 1 4.5 3" />
            @break

        @case('logout')
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="m15 16 4-4-4-4m4 4H9" />
            @break
    @endswitch
</svg>
