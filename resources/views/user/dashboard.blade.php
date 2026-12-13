<x-app-layout title="Encoder Dashboard" heading="Encoder Dashboard">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Welcome, {{ auth()->user()->name }}</h2>
                <p class="text-sm text-slate-600">Manage your encoded Philippine election candidates and track deletion requests.</p>
            </div>
            <a href="{{ route('user.candidates.create') }}" class="px-4 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition shadow-xs">
                + Encode New Candidate
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="My Candidates" :value="$myCandidatesCount" :href="route('user.candidates.index')" subtitle="Active profiles encoded by you" accent="navy" />
            <x-stat-card label="Pending Deletions" :value="$pendingDeletionCount" :href="route('user.deletion-requests.index', ['status' => 'pending'])" subtitle="Awaiting admin review" accent="amber" />
            <x-stat-card label="Approved Deletions" :value="$approvedDeletionCount" :href="route('user.deletion-requests.index', ['status' => 'approved'])" subtitle="Soft-deleted after approval" accent="emerald" />
            <x-stat-card label="Rejected Deletions" :value="$rejectedDeletionCount" :href="route('user.deletion-requests.index', ['status' => 'rejected'])" subtitle="Remained active with remarks" accent="rose" />
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Recently Encoded Candidates</h3>
                    <a href="{{ route('user.candidates.index') }}" class="text-xs font-medium text-civic-700 hover:text-civic-900">View all &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentCandidates as $candidate)
                        <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70">
                            <div class="min-w-0">
                                <a href="{{ route('user.candidates.show', $candidate) }}" class="font-semibold text-sm text-civic-900 hover:underline truncate block">
                                    {{ $candidate->full_name }}
                                </a>
                                <div class="text-xs text-slate-500 mt-0.5 truncate">
                                    {{ $candidate->position->name }} &bull; {{ $candidate->election->name }} &bull; {{ $candidate->region->name }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if ($candidate->pendingDeletionRequest)
                                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">Deletion Pending</span>
                                @endif
                                <x-status-badge :status="$candidate->status" />
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-slate-500">
                            You have not encoded any candidates yet.
                            <a href="{{ route('user.candidates.create') }}" class="text-civic-700 font-semibold hover:underline">Encode your first candidate</a>.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Deletion Request Status</h3>
                    <a href="{{ route('user.deletion-requests.index') }}" class="text-xs font-medium text-civic-700 hover:text-civic-900">Track all &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentDeletionRequests as $req)
                        <div class="px-6 py-3.5 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-medium text-slate-900 truncate">{{ $req->candidate?->full_name ?? 'Deleted Candidate' }}</span>
                                <x-status-badge :status="$req->status" />
                            </div>
                            @if ($req->admin_remarks)
                                <p class="text-xs text-slate-600 line-clamp-2">Remarks: {{ $req->admin_remarks }}</p>
                            @else
                                <p class="text-xs text-slate-400">Submitted {{ $req->created_at->diffForHumans() }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-slate-500">
                            No deletion requests submitted.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
