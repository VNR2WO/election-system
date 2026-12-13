<x-app-layout title="Activity Logs" heading="System Activity Logs">
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @if (request()->filled('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description or action..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

            <select name="action" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                @endforeach
            </select>

            <select name="user_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Users</option>
                @foreach ($users as $actor)
                    <option value="{{ $actor->id }}" @selected((string) request('user_id') === (string) $actor->id)>
                        {{ $actor->name }} ({{ $actor->role->label() }})
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-civic-800 text-white text-sm font-medium hover:bg-civic-900 cursor-pointer">Filter</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Timestamp</th>
                            <th class="px-5 py-3 text-left font-semibold">User</th>
                            <th class="px-5 py-3 text-left font-semibold">Action</th>
                            <th class="px-5 py-3 text-left font-semibold">Description</th>
                            <th class="px-5 py-3 text-left font-semibold">Subject</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i:s A') }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if ($log->user)
                                        <div class="font-medium text-slate-900">{{ $log->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $log->user->role->label() }}</div>
                                    @else
                                        <span class="text-slate-500">System</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <code class="text-xs bg-civic-50 text-civic-800 px-2 py-0.5 rounded border border-civic-100">{{ $log->action }}</code>
                                </td>
                                <td class="px-5 py-3 text-slate-700">{{ $log->description }}</td>
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">
                                    @if ($log->subject_type)
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">No activity logs recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-pagination :paginator="$logs" />
        </div>
    </div>
</x-app-layout>
