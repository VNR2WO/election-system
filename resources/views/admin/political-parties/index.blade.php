<x-app-layout title="Political Parties" heading="Manage Political Parties">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-600">Accredited Philippine political parties and coalitions. Independent candidates require no party.</p>
            <a href="{{ route('admin.political-parties.create') }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                + Add Political Party
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Party Name</th>
                            <th class="px-5 py-3 text-left font-semibold">Abbreviation</th>
                            <th class="px-5 py-3 text-left font-semibold">Description</th>
                            <th class="px-5 py-3 text-left font-semibold">Candidates</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($parties as $party)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $party->name }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $party->abbreviation ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ Str::limit($party->description, 90) ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $party->candidates_count }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.political-parties.edit', $party) }}" class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-civic-700 hover:bg-civic-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.political-parties.destroy', $party) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-confirmation-open
                                                data-confirmation-title="Delete political party?"
                                                data-confirmation-message="Delete {{ $party->name }}? This action cannot be undone."
                                                data-confirmation-submit-label="Delete"
                                                class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No political parties registered.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$parties" />
        </div>
    </div>
</x-app-layout>
