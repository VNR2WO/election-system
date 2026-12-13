<x-app-layout title="Edit Position" heading="Edit Position: {{ $position->name }}">
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('admin.positions.update', $position) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Position Name <span class="text-rose-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $position->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="level" class="block text-sm font-medium text-slate-700 mb-1">Election Level <span class="text-rose-600">*</span></label>
                <select id="level" name="level" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($levels as $levelOption)
                        <option value="{{ $levelOption->value }}" @selected(old('level', $position->level->value) === $levelOption->value)>{{ $levelOption->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $position->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.positions.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 cursor-pointer">Update Position</button>
            </div>
        </form>
    </div>
</x-app-layout>
