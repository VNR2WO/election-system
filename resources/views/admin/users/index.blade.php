<x-app-layout title="User Accounts" heading="Manage User Accounts">
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @if (request()->filled('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

            <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Roles</option>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption->value }}" @selected(request('role') === $roleOption->value)>{{ $roleOption->label() }}</option>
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
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">User</th>
                            <th class="px-5 py-3 text-left font-semibold">Role</th>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Candidates</th>
                            <th class="px-5 py-3 text-left font-semibold">Reviewed By</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $account)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $account->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $account->email }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $account->role->label() }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$account->status" /></td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $account->candidates_count }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-500">
                                    {{ $account->reviewer?->name ?? '—' }}
                                    @if ($account->reviewed_at)
                                        <div>{{ $account->reviewed_at->format('M d, Y') }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.users.edit', $account) }}" class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-civic-700 hover:bg-civic-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition">Manage</a>
                                        @if ($account->id !== auth()->id() && ! $account->isInactive())
                                            <button type="button"
                                                    data-user-deactivation-open
                                                    data-deactivate-action="{{ route('admin.users.deactivate', $account) }}"
                                                    data-user-name="{{ $account->name }}"
                                                    class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-700 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                                Deactivate
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$users" />
        </div>
    </div>

    <dialog id="user-deactivation-confirmation"
            aria-labelledby="user-deactivation-title"
            aria-describedby="user-deactivation-description"
            class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/50">
        <div class="p-6">
            <h2 id="user-deactivation-title" class="text-lg font-semibold">Deactivate account?</h2>
            <p id="user-deactivation-description" class="mt-2 text-sm text-slate-600">
                Deactivate <span data-user-deactivation-name class="font-medium text-slate-800"></span>? They will lose sign-in access, but their records will be kept.
            </p>
            <div class="mt-6 flex justify-end gap-3">
                <form method="dialog">
                    <button type="submit" autofocus class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                        Cancel
                    </button>
                </form>
                <form method="POST" action="" data-user-deactivation-form>
                    @csrf
                    <button type="submit" class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 transition cursor-pointer">
                        Deactivate account
                    </button>
                </form>
            </div>
        </div>
    </dialog>
</x-app-layout>
