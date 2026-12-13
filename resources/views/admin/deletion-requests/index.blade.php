<x-app-layout title="Candidate Deletion Requests" heading="Candidate Deletion Requests">
    <div class="space-y-6">
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
                <a href="{{ route('admin.deletion-requests.index', array_filter(['status' => $key, 'per_page' => request('per_page')])) }}"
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
                            <th class="px-5 py-3 text-left font-semibold">Requested By</th>
                            <th class="px-5 py-3 text-left font-semibold">Reason</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Submitted</th>
                            <th class="px-5 py-3 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($deletionRequests as $req)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $req->candidate?->full_name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ $req->candidate?->position?->name }} &bull; {{ $req->candidate?->region?->name }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-slate-800">{{ $req->requester?->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $req->requester?->email }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 max-w-xs">{{ Str::limit($req->reason, 90) }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$req->status" /></td>
                                <td class="px-5 py-3.5 text-xs text-slate-500 whitespace-nowrap">{{ $req->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.deletion-requests.show', $req) }}" class="px-3 py-1.5 rounded-lg bg-civic-50 text-civic-800 font-medium text-xs hover:bg-civic-100">
                                        {{ $req->isPending() ? 'Review Request' : 'View Details' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                    No deletion requests found in this status.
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
