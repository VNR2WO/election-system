<x-app-layout title="My Candidates" heading="My Candidates">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-slate-600">Showing candidates personally encoded by your account.</p>
            <a href="{{ route('user.candidates.create') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                + Encode Candidate
            </a>
        </div>

        <form method="GET" action="{{ route('user.candidates.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
            @if (request()->filled('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search candidate name..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

            <select name="election_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Elections</option>
                @foreach ($elections as $election)
                    <option value="{{ $election->id }}" @selected((string) request('election_id') === (string) $election->id)>{{ $election->name }}</option>
                @endforeach
            </select>

            <select name="position_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Positions</option>
                @foreach ($positions as $position)
                    <option value="{{ $position->id }}" @selected((string) request('position_id') === (string) $position->id)>{{ $position->name }}</option>
                @endforeach
            </select>

            <select name="region_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Regions</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected((string) request('region_id') === (string) $region->id)>{{ $region->name }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-civic-800 text-white text-sm font-medium hover:bg-civic-900 cursor-pointer">Filter</button>
                <a href="{{ route('user.candidates.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Candidate</th>
                            <th class="px-5 py-3 text-left font-semibold">Position &amp; Election</th>
                            <th class="px-5 py-3 text-left font-semibold">Party</th>
                            <th class="px-5 py-3 text-left font-semibold">Jurisdiction</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($candidates as $candidate)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-medium text-slate-900">
                                    <a href="{{ route('user.candidates.show', $candidate) }}" class="hover:text-civic-700 hover:underline">
                                        {{ $candidate->full_name }}
                                    </a>
                                    @if ($candidate->pendingDeletionRequest)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                                Deletion Requested
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    <div class="font-medium">{{ $candidate->position->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $candidate->election->name }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $candidate->politicalParty?->abbreviation ?? $candidate->politicalParty?->name ?? 'Independent' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 text-xs">
                                    <div>{{ $candidate->region->name }}</div>
                                    @if ($candidate->province || $candidate->cityMunicipality)
                                        <div class="text-slate-500">
                                            {{ collect([$candidate->barangay?->name, $candidate->cityMunicipality?->name, $candidate->province?->name])->filter()->implode(', ') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$candidate->status" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('user.candidates.show', $candidate) }}" class="text-civic-700 hover:text-civic-900 font-medium">View</a>
                                    <a href="{{ route('user.candidates.edit', $candidate) }}" class="text-slate-700 hover:text-slate-900 font-medium">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                    No candidates found matching your filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$candidates" />
        </div>
    </div>
</x-app-layout>
