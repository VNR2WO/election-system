<x-app-layout title="Edit User Account" heading="Manage User: {{ $managedUser->name }}">
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name <span class="text-rose-600">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $managedUser->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address <span class="text-rose-600">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email', $managedUser->email) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Role <span class="text-rose-600">*</span></label>
                    <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->value }}" @selected(old('role', $managedUser->role->value) === $roleOption->value)>{{ $roleOption->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Account Status <span class="text-rose-600">*</span></label>
                    <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $managedUser->status->value) === $statusOption->value)>{{ $statusOption->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="rejection_reason" class="block text-sm font-medium text-slate-700 mb-1">Rejection / Status Remarks</label>
                <textarea id="rejection_reason" name="rejection_reason" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('rejection_reason', $managedUser->rejection_reason) }}</textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Reset Password (Optional)</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-16 text-sm">
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                            Show
                        </button>
                    </div>
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-16 text-sm">
                        <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password confirmation" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                            Show
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 cursor-pointer">Save Account</button>
            </div>
        </form>
    </div>
</x-app-layout>
