<x-app-layout title="Election Positions" heading="Manage Election Positions">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-600">Standard Philippine elective offices and custom positions across all levels.</p>
            <a href="{{ route('admin.positions.create') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                + Add Position
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Position Name</th>
                            <th class="px-5 py-3 text-left font-semibold">Election Level</th>
                            <th class="px-5 py-3 text-left font-semibold">Description</th>
                            <th class="px-5 py-3 text-left font-semibold">Candidates</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($positions as $position)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $position->name }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-civic-50 text-civic-800 border border-civic-200">
                                        {{ $position->level->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ Str::limit($position->description, 90) ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $position->candidates_count }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.positions.edit', $position) }}" class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-civic-700 hover:bg-civic-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.positions.destroy', $position) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-confirmation-open
                                                data-confirmation-title="Delete position?"
                                                data-confirmation-message="Delete {{ $position->name }}? This action cannot be undone."
                                                data-confirmation-submit-label="Delete"
                                                class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No positions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$positions" />
        </div>
    </div>
</x-app-layout>
