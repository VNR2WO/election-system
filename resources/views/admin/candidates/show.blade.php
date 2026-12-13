<x-app-layout title="{{ $candidate->full_name }}" heading="Candidate Record (Admin View)">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.candidates.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                &larr; Back to Candidates
            </a>
            <div class="flex flex-wrap gap-2">
                @if (! $candidate->trashed())
                    <a href="{{ route('admin.candidates.edit', $candidate) }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                        Edit Candidate
                    </a>
                    <form method="POST" action="{{ route('admin.candidates.destroy', $candidate) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Soft-delete this candidate?')" class="px-4 py-2 rounded-lg bg-rose-700 text-white text-sm font-semibold hover:bg-rose-800 transition cursor-pointer">
                            Soft-Delete Candidate
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.candidates.restore', $candidate) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition cursor-pointer">
                            Restore Candidate
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.candidates.force-delete', $candidate) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Permanently delete this candidate? This cannot be undone.')" class="px-4 py-2 rounded-lg bg-rose-800 text-white text-sm font-semibold hover:bg-rose-900 transition cursor-pointer">
                            Permanently Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @include('candidates._details', ['candidate' => $candidate, 'isAdminView' => true])
    </div>
</x-app-layout>
