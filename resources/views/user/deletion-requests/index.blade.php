<x-app-layout title="Deletion Requests" heading="My Deletion Requests">
    <div class="space-y-6">
        <div class="flex flex-wrap gap-2">
            @foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                <a href="{{ route('user.deletion-requests.index', array_filter(['status' => $key, 'per_page' => request('per_page')])) }}"
                   class="px-3.5 py-1.5 rounded-lg text-sm font-medium border transition {{ $statusFilter === $key ? 'bg-civic-900 text-white border-civic-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Candidate</th>
                            <th class="px-5 py-3 text-left font-semibold">Reason Submitted</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Administrator Remarks</th>
                            <th class="px-5 py-3 text-left font-semibold">Reviewed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($deletionRequests as $req)
                            <tr>
                                <td class="px-5 py-3.5">
                                    @if ($req->candidate && ! $req->candidate->trashed())
                                        <a href="{{ route('user.candidates.show', $req->candidate) }}" class="font-semibold text-civic-800 hover:underline">
                                            {{ $req->candidate->full_name }}
                                        </a>
                                    @else
                                        <span class="font-semibold text-slate-800">{{ $req->candidate?->full_name ?? 'Candidate Removed' }}</span>
                                    @endif
                                    <div class="text-xs text-slate-500">
                                        {{ $req->candidate?->position?->name }} &bull; {{ $req->candidate?->election?->name }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 max-w-xs">{{ $req->reason }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$req->status" /></td>
                                <td class="px-5 py-3.5 text-slate-600 max-w-xs">
                                    {{ $req->admin_remarks ?: 'Pending review' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-500">
                                    @if ($req->reviewed_at)
                                        <div>{{ $req->reviewed_at->format('M d, Y h:i A') }}</div>
                                        @if ($req->reviewer)
                                            <div>by {{ $req->reviewer->name }}</div>
                                        @endif
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                    No deletion requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$deletionRequests" />
        </div>
    </div>
</x-app-layout>
