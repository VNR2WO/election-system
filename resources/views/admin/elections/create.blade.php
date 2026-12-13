<x-app-layout title="Create Election" heading="Create Election">
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('admin.elections.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Election Name <span class="text-rose-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label for="election_type" class="block text-sm font-medium text-slate-700 mb-1">Election Type <span class="text-rose-600">*</span></label>
                    <select id="election_type" name="election_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (['National & Local', 'National', 'Local', 'Barangay & SK', 'Special'] as $type)
                            <option value="{{ $type }}" @selected(old('election_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="election_date" class="block text-sm font-medium text-slate-700 mb-1">Election Date <span class="text-rose-600">*</span></label>
                    <input id="election_date" name="election_date" type="date" value="{{ old('election_date') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-rose-600">*</span></label>
                    <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', 'upcoming') === $statusOption->value)>{{ $statusOption->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.elections.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 cursor-pointer">Save Election</button>
            </div>
        </form>
    </div>
</x-app-layout>
