<x-app-layout title="Administrator Dashboard" heading="Administrator Dashboard">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Nationwide Electoral Overview</h2>
                <p class="text-sm text-slate-600">Monitor candidate filings, encoder approvals, deletion reviews, and system audit trails.</p>
            </div>
            <a href="{{ route('admin.candidates.create') }}" class="px-4 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition shadow-xs">
                + Add Candidate
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="Total Candidates" :value="$totalCandidates" :href="route('admin.candidates.index')" subtitle="{{ $trashedCandidatesCount }} soft-deleted in archive" accent="navy" />
            <x-stat-card label="Total Users" :value="$totalUsers" :href="route('admin.users.index')" subtitle="All registered accounts" accent="emerald" />
            <x-stat-card label="Pending Registrations" :value="$pendingRegistrations" :href="route('admin.registrations.index', ['status' => 'pending'])" subtitle="Awaiting account approval" accent="amber" />
            <x-stat-card label="Pending Deletion Requests" :value="$pendingDeletionRequests" :href="route('admin.deletion-requests.index', ['status' => 'pending'])" subtitle="Awaiting review & decision" accent="rose" />
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Candidates by Election</h3>
                    <a href="{{ route('admin.elections.index') }}" class="text-xs font-medium text-civic-700 hover:underline">Manage Elections &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($candidatesByElection as $election)
                        <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-slate-900 truncate">{{ $election->name }}</div>
                                <div class="text-xs text-slate-500">{{ $election->election_date->format('M d, Y') }} &bull; {{ $election->status->label() }}</div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-civic-50 text-civic-800 text-xs font-semibold border border-civic-100 shrink-0">
                                {{ $election->candidates_count }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">No elections configured.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Candidates by Position</h3>
                    <a href="{{ route('admin.positions.index') }}" class="text-xs font-medium text-civic-700 hover:underline">Manage Positions &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                    @forelse ($candidatesByPosition as $position)
                        <div class="px-6 py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <span class="text-sm font-medium text-slate-900">{{ $position->name }}</span>
                                <span class="ml-2 text-xs text-slate-500">({{ $position->level->label() }})</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800 text-xs font-semibold shrink-0">
                                {{ $position->candidates_count }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">No positions configured.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">Recent Nationwide Activities</h3>
                <a href="{{ route('admin.activity-logs.index') }}" class="text-xs font-medium text-civic-700 hover:underline">View full audit log &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Timestamp</th>
                            <th class="px-5 py-3 text-left font-semibold">Actor</th>
                            <th class="px-5 py-3 text-left font-semibold">Action</th>
                            <th class="px-5 py-3 text-left font-semibold">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentActivities as $activity)
                            <tr>
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $activity->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-800 whitespace-nowrap">{{ $activity->user?->name ?? 'System' }}</td>
                                <td class="px-5 py-3"><code class="text-xs bg-slate-100 px-2 py-0.5 rounded text-civic-800">{{ $activity->action }}</code></td>
                                <td class="px-5 py-3 text-slate-600">{{ $activity->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500">No activity recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
