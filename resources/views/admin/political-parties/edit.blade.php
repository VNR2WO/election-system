<x-app-layout title="Edit Political Party" heading="Edit Political Party: {{ $party->name }}">
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('admin.political-parties.update', $party) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Party Name <span class="text-rose-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $party->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="abbreviation" class="block text-sm font-medium text-slate-700 mb-1">Abbreviation</label>
                <input id="abbreviation" name="abbreviation" type="text" value="{{ old('abbreviation', $party->abbreviation) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $party->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.political-parties.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 cursor-pointer">Update Party</button>
            </div>
        </form>
    </div>
</x-app-layout>
