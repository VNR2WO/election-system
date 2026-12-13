<x-app-layout title="Elections" heading="Manage Elections">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-600">Configure national, local, barangay, and special elections.</p>
            <a href="{{ route('admin.elections.create') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                + Add Election
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Election Name</th>
                            <th class="px-5 py-3 text-left font-semibold">Type</th>
                            <th class="px-5 py-3 text-left font-semibold">Date</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Candidates</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($elections as $election)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $election->name }}</div>
                                    @if ($election->description)
                                        <div class="text-xs text-slate-500">{{ Str::limit($election->description, 80) }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $election->election_type }}</td>
                                <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $election->election_date->format('M d, Y') }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$election->status" /></td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $election->candidates_count }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.elections.edit', $election) }}" class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-civic-700 hover:bg-civic-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.elections.destroy', $election) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-confirmation-open
                                                data-confirmation-title="Delete election?"
                                                data-confirmation-message="Delete {{ $election->name }}? This action cannot be undone."
                                                data-confirmation-submit-label="Delete"
                                                class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No elections created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$elections" />
        </div>
    </div>
</x-app-layout>
