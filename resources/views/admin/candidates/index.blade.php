<x-app-layout title="All Candidates Nationwide" heading="Nationwide Candidate Registry">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                @foreach (['active' => 'Active Records', 'trashed' => 'Soft-Deleted Archive', 'all' => 'All Records'] as $key => $label)
                    <a href="{{ route('admin.candidates.index', array_merge(request()->except('page'), ['trashed' => $key])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium border transition {{ $trashedFilter === $key ? 'bg-civic-900 text-white border-civic-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('admin.candidates.create') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                + Add Candidate
            </a>
        </div>

        <form method="GET" action="{{ route('admin.candidates.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="hidden" name="trashed" value="{{ $trashedFilter }}">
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

            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected(request('status') === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-civic-800 text-white text-sm font-medium hover:bg-civic-900 cursor-pointer">Filter</button>
                <a href="{{ route('admin.candidates.index', ['trashed' => $trashedFilter]) }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Candidate</th>
                            <th class="px-5 py-3 text-left font-semibold">Position &amp; Election</th>
                            <th class="px-5 py-3 text-left font-semibold">Geography</th>
                            <th class="px-5 py-3 text-left font-semibold">Encoded By</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($candidates as $candidate)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.candidates.show', $candidate) }}" class="font-semibold text-civic-900 hover:underline">
                                        {{ $candidate->full_name }}
                                    </a>
                                    <div class="text-xs text-slate-500">
                                        {{ $candidate->politicalParty?->abbreviation ?? $candidate->politicalParty?->name ?? 'Independent' }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-slate-800">{{ $candidate->position->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $candidate->election->name }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    <div>{{ $candidate->region->name }}</div>
                                    @if ($candidate->province || $candidate->cityMunicipality)
                                        <div class="text-slate-500">
                                            {{ collect([$candidate->barangay?->name, $candidate->cityMunicipality?->name, $candidate->province?->name])->filter()->implode(', ') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $candidate->user?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        <x-status-badge :status="$candidate->status" />
                                        @if ($candidate->trashed())
                                            <x-status-badge status="soft_deleted" />
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.candidates.show', $candidate) }}" class="text-civic-700 hover:text-civic-900 font-medium">View</a>
                                    @if (! $candidate->trashed())
                                        <a href="{{ route('admin.candidates.edit', $candidate) }}" class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-civic-700 hover:bg-civic-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition">Edit</a>
                                        <form method="POST" action="{{ route('admin.candidates.destroy', $candidate) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    data-confirmation-open
                                                    data-confirmation-title="Delete candidate?"
                                                    data-confirmation-message="Move {{ $candidate->full_name }} to the deleted archive? You can restore them later."
                                                    data-confirmation-submit-label="Move to archive"
                                                    class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.candidates.restore', $candidate) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-medium cursor-pointer">Restore</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.candidates.force-delete', $candidate) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    data-confirmation-open
                                                    data-confirmation-title="Permanently delete candidate?"
                                                    data-confirmation-message="Permanently delete {{ $candidate->full_name }}? This action cannot be undone."
                                                    data-confirmation-submit-label="Delete permanently"
                                                    class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                                Force Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                    No candidates found.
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
