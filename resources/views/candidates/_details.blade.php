@php
    $isAdminView = $isAdminView ?? false;
@endphp

<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <div class="flex flex-col sm:flex-row gap-6 items-start">
            <div class="w-28 h-28 rounded-xl border border-slate-200 bg-civic-50 overflow-hidden flex items-center justify-center shrink-0">
                @if ($candidate->photo)
                    <img src="{{ route('candidates.photo', $candidate) }}" alt="{{ $candidate->full_name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-2xl font-bold text-civic-800">
                        {{ strtoupper(substr($candidate->first_name, 0, 1).substr($candidate->last_name, 0, 1)) }}
                    </span>
                @endif
            </div>

            <div class="flex-1 min-w-0 space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-2xl font-bold text-slate-900">{{ $candidate->full_name }}</h2>
                    <x-status-badge :status="$candidate->status" />
                    @if ($candidate->trashed())
                        <x-status-badge status="soft_deleted" />
                    @endif
                    @if ($candidate->pendingDeletionRequest)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                            Deletion Pending Review
                        </span>
                    @endif
                </div>

                <div class="text-sm text-slate-700 font-medium">
                    {{ $candidate->position->name }} ({{ $candidate->position->level->label() }}) &bull; {{ $candidate->election->name }}
                </div>

                <div class="flex flex-wrap gap-x-6 gap-y-1 text-xs text-slate-600 pt-1">
                    <span>
                        <strong>Party:</strong>
                        {{ $candidate->politicalParty ? $candidate->politicalParty->name.($candidate->politicalParty->abbreviation ? " ({$candidate->politicalParty->abbreviation})" : '') : 'Independent' }}
                    </span>
                    <span><strong>Region:</strong> {{ $candidate->region->name }}</span>
                    @if ($candidate->province)
                        <span><strong>Province:</strong> {{ $candidate->province->name }}</span>
                    @elseif ($candidate->cityMunicipality)
                        <span><strong>Province:</strong> Independent / No Province</span>
                    @endif
                    @if ($candidate->cityMunicipality)
                        <span><strong>City/Municipality:</strong> {{ $candidate->cityMunicipality->name }}</span>
                    @endif
                    @if ($candidate->barangay)
                        <span><strong>Barangay:</strong> {{ $candidate->barangay->name }}</span>
                    @endif
                </div>

                @if ($isAdminView && $candidate->user)
                    <div class="text-xs text-slate-500 pt-1">
                        Encoded by: <span class="font-medium text-slate-700">{{ $candidate->user->name }}</span> ({{ $candidate->user->email }})
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Personal Details</h3>
            <dl class="space-y-2.5 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Birth Date</dt>
                    <dd class="font-medium text-slate-800">{{ $candidate->birth_date?->format('F d, Y') ?? 'Not specified' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Occupation</dt>
                    <dd class="font-medium text-slate-800">{{ $candidate->occupation ?: 'Not specified' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Contact Number</dt>
                    <dd class="font-medium text-slate-800">{{ $candidate->contact_number ?: 'Not specified' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Contact Email</dt>
                    <dd class="font-medium text-slate-800">{{ $candidate->contact_email ?: 'Not specified' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Residential Address</dt>
                    <dd class="font-medium text-slate-800">{{ $candidate->residential_address ?: 'Not specified' }}</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Biography</h3>
            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $candidate->biography ?: 'No biography recorded for this candidate.' }}
            </p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Educational Background</h3>
            @forelse ($candidate->educations as $education)
                <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/70">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-semibold text-sm text-slate-900">
                            {{ $education->qualification }}
                            @if ($education->field_of_study)
                                <span class="font-normal text-slate-600">in {{ $education->field_of_study }}</span>
                            @endif
                        </div>
                        @if ($education->is_highest)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-civic-100 text-civic-800">Highest</span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-600 mt-1">{{ $education->institution }}</div>
                    @if ($education->start_year || $education->end_year)
                        <div class="text-xs text-slate-500 mt-0.5">{{ $education->start_year ?? '—' }} &ndash; {{ $education->end_year ?? '—' }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No educational records added.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Employment &amp; Service History</h3>
            @forelse ($candidate->experiences as $experience)
                <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/70">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-semibold text-sm text-slate-900">{{ $experience->job_title }}</div>
                        @if ($experience->is_current)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Current</span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-700 font-medium mt-0.5">{{ $experience->organization }}</div>
                    @if ($experience->start_date || $experience->end_date || $experience->is_current)
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $experience->start_date?->format('M Y') ?? '—' }} &ndash; {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?? '—') }}
                        </div>
                    @endif
                    @if ($experience->description)
                        <p class="text-xs text-slate-600 mt-2">{{ $experience->description }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No employment history recorded.</p>
            @endforelse
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Deletion Request History</h3>
            @forelse ($candidate->deletionRequests as $req)
                <div class="p-3.5 rounded-lg border border-slate-200 space-y-1.5 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <x-status-badge :status="$req->status" />
                        <span class="text-xs text-slate-500">{{ $req->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="text-xs text-slate-700"><strong>Reason:</strong> {{ $req->reason }}</div>
                    @if ($req->reviewer)
                        <div class="text-xs text-slate-600">
                            <strong>Reviewed by:</strong> {{ $req->reviewer->name }}
                            @if ($req->reviewed_at) on {{ $req->reviewed_at->format('M d, Y h:i A') }} @endif
                        </div>
                    @endif
                    @if ($req->admin_remarks)
                        <div class="text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded p-2">
                            <strong>Admin Remarks:</strong> {{ $req->admin_remarks }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No deletion requests submitted for this candidate.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Status Audit Log</h3>
            @forelse ($candidate->statusLogs as $log)
                <div class="p-3 rounded-lg border border-slate-200 text-xs space-y-1">
                    <div class="flex items-center justify-between text-slate-500">
                        <span>By <strong class="text-slate-700">{{ $log->user->name ?? 'System' }}</strong></span>
                        <span>{{ $log->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="text-slate-800">
                        @if ($log->old_status)
                            <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $log->old_status)) }}</span> &rarr;
                        @endif
                        <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $log->new_status)) }}</span>
                    </div>
                    @if ($log->remarks)
                        <div class="text-slate-600">{{ $log->remarks }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No status history recorded.</p>
            @endforelse
        </div>
    </div>
</div>
