<x-app-layout title="Review Deletion Request" heading="Review Candidate Deletion Request">
    <div class="space-y-6">
        <a href="{{ route('admin.deletion-requests.index') }}" class="inline-block text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Back to Deletion Requests
        </a>

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Request #{{ $deletionRequest->id }}</h2>
                        <p class="text-xs text-slate-500">Submitted on {{ $deletionRequest->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <x-status-badge :status="$deletionRequest->status" />
                </div>

                <div class="space-y-3 text-sm">
                    <div>
                        <div class="text-xs font-semibold uppercase text-slate-500">Target Candidate</div>
                        <div class="mt-1 font-semibold text-civic-900">
                            <a href="{{ route('admin.candidates.show', $deletionRequest->candidate) }}" class="hover:underline">
                                {{ $deletionRequest->candidate->full_name }}
                            </a>
                        </div>
                        <div class="text-xs text-slate-600">
                            {{ $deletionRequest->candidate->position->name }} &bull; {{ $deletionRequest->candidate->election->name }} &bull; {{ $deletionRequest->candidate->region->name }}
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase text-slate-500">Requested By</div>
                        <div class="mt-1 text-slate-800">{{ $deletionRequest->requester->name }} ({{ $deletionRequest->requester->email }})</div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase text-slate-500">Reason Provided</div>
                        <div class="mt-1 p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 whitespace-pre-line">{{ $deletionRequest->reason }}</div>
                    </div>

                    @if (! $deletionRequest->isPending())
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <div class="text-xs font-semibold uppercase text-slate-500">Decision Record</div>
                            <div class="text-xs text-slate-600">
                                Reviewed by <strong>{{ $deletionRequest->reviewer?->name ?? 'Admin' }}</strong> on {{ $deletionRequest->reviewed_at?->format('M d, Y h:i A') }}
                            </div>
                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-800">
                                {{ $deletionRequest->admin_remarks ?: 'No remarks provided.' }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($deletionRequest->isPending())
                <div class="space-y-4">
                    <form method="POST" action="{{ route('admin.deletion-requests.approve', $deletionRequest) }}" class="bg-white rounded-xl border border-emerald-200 shadow-xs p-5 space-y-3">
                        @csrf
                        <h3 class="font-semibold text-emerald-900 text-sm">Approve Deletion</h3>
                        <p class="text-xs text-slate-600">Approving will soft-delete the candidate while preserving audit and deletion records.</p>
                        <div>
                            <label for="approve_remarks" class="block text-xs font-medium text-slate-700 mb-1">Administrator Remarks (Optional)</label>
                            <textarea id="approve_remarks" name="admin_remarks" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition cursor-pointer">
                            Approve &amp; Soft-Delete Candidate
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.deletion-requests.reject', $deletionRequest) }}" class="bg-white rounded-xl border border-rose-200 shadow-xs p-5 space-y-3">
                        @csrf
                        <h3 class="font-semibold text-rose-900 text-sm">Reject Deletion</h3>
                        <p class="text-xs text-slate-600">Rejecting keeps the candidate active and displays your remarks to the encoder.</p>
                        <div>
                            <label for="reject_remarks" class="block text-xs font-medium text-slate-700 mb-1">Rejection Remarks <span class="text-rose-600">*</span></label>
                            <textarea id="reject_remarks" name="admin_remarks" rows="3" required placeholder="Explain why this deletion request is denied..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 px-4 rounded-lg bg-rose-700 text-white text-sm font-semibold hover:bg-rose-800 transition cursor-pointer">
                            Reject Request
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
