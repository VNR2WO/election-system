<x-app-layout title="System Settings" heading="System Settings">
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
        <div>
            <h2 class="text-base font-semibold text-civic-950">General System Configuration</h2>
            <p class="text-xs text-slate-500 mt-0.5">Configure system identity, default election selection, and encoder registration guidance.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="site_name" class="block text-sm font-medium text-slate-700 mb-1">System Name <span class="text-rose-600">*</span></label>
                <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $siteName) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="default_election_id" class="block text-sm font-medium text-slate-700 mb-1">Default Election for New Candidate Encoding</label>
                <select id="default_election_id" name="default_election_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- No Default --</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected((string) old('default_election_id', $defaultElectionId) === (string) $election->id)>
                            {{ $election->name }} ({{ $election->status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="registration_notice" class="block text-sm font-medium text-slate-700 mb-1">Public Registration Notice</label>
                <textarea id="registration_notice" name="registration_notice" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('registration_notice', $registrationNotice) }}</textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition cursor-pointer">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
