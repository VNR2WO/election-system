<x-app-layout title="Registration Approvals" heading="Account Registration Approvals">
    <div class="space-y-6">
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                <a href="{{ route('admin.registrations.index', array_filter(['status' => $key, 'per_page' => request('per_page')])) }}"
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
                            <th class="px-5 py-3 text-left font-semibold">Applicant</th>
                            <th class="px-5 py-3 text-left font-semibold">Registered On</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Review Details</th>
                            <th class="px-5 py-3 text-right font-semibold">Decision</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($registrations as $applicant)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $applicant->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $applicant->email }}</div>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">{{ $applicant->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$applicant->status" /></td>
                                <td class="px-5 py-4 text-xs text-slate-600 max-w-xs">
                                    @if ($applicant->reviewer)
                                        <div>Reviewed by {{ $applicant->reviewer->name }} on {{ $applicant->reviewed_at?->format('M d, Y') }}</div>
                                    @endif
                                    @if ($applicant->rejection_reason)
                                        <div class="text-rose-700 mt-0.5">Reason: {{ $applicant->rejection_reason }}</div>
                                    @endif
                                    @if (! $applicant->reviewer && ! $applicant->rejection_reason)
                                        &mdash;
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($applicant->isPending())
                                        <div class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.registrations.approve', $applicant) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 cursor-pointer">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.registrations.reject', $applicant) }}" class="flex items-center gap-1.5">
                                                @csrf
                                                <input type="text" name="rejection_reason" required minlength="5" placeholder="Rejection reason..."
                                                       class="w-44 rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-700 text-white text-xs font-semibold hover:bg-rose-800 cursor-pointer">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <a href="{{ route('admin.users.edit', $applicant) }}" class="text-civic-700 hover:underline text-xs font-medium">Manage User</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                    No {{ $statusFilter }} registrations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$registrations" />
        </div>
    </div>
</x-app-layout>
