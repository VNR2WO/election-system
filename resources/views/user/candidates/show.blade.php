<x-app-layout title="{{ $candidate->full_name }}" heading="Candidate Profile">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('user.candidates.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                &larr; Back to My Candidates
            </a>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('user.candidates.edit', $candidate) }}" class="px-4 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition">
                    Edit Candidate
                </a>
            </div>
        </div>

        @include('candidates._details', ['candidate' => $candidate, 'isAdminView' => false])

        {{-- Request Deletion Workflow Section --}}
        <div class="bg-white rounded-xl border border-rose-200 shadow-xs p-6 space-y-4">
            <div>
                <h3 class="text-base font-semibold text-rose-900">Request Candidate Deletion</h3>
                <p class="text-xs text-slate-600 mt-0.5">
                    Regular users cannot delete records directly. Submit a formal deletion request with your reason for administrator review. The candidate remains active while pending.
                </p>
            </div>

            @if ($candidate->pendingDeletionRequest)
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    <div class="font-semibold">A deletion request is currently pending administrator review.</div>
                    <p class="mt-1 text-xs">Submitted reason: {{ $candidate->pendingDeletionRequest->reason }}</p>
                </div>
            @else
                <form method="POST" action="{{ route('user.candidates.deletion-requests.store', $candidate) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="reason" class="block text-sm font-medium text-slate-700 mb-1">Reason for Deletion <span class="text-rose-600">*</span></label>
                        <textarea id="reason" name="reason" rows="3" required minlength="10"
                                  placeholder="Explain why this candidate record should be deleted (e.g., duplicate entry, withdrawal before filing deadline)..."
                                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 focus:outline-none">{{ old('reason') }}</textarea>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-700 text-white text-sm font-semibold hover:bg-rose-800 transition cursor-pointer">
                        Request Deletion
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
