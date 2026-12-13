<x-app-layout title="My Profile" heading="My Profile">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-base font-semibold text-civic-950 mb-4">Account Information</h2>

            <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <h3 class="text-sm font-semibold text-slate-800">Change Password (Optional)</h3>

                    <div>
                        <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Current Password</label>
                        <div class="relative">
                            <input id="current_password" name="current_password" type="password"
                                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-16 text-sm">
                            <button type="button" data-password-toggle aria-controls="current_password" aria-label="Show current password" aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">New Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-16 text-sm">
                                <button type="button" data-password-toggle aria-controls="password" aria-label="Show new password" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                                    Show
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-16 text-sm">
                                <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password confirmation" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                                    Show
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition cursor-pointer">
                        Save Profile Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4 h-fit">
            <h2 class="text-base font-semibold text-civic-950">Account Verification Status</h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <x-status-badge :status="$user->status" />
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Role</span>
                    <span class="font-medium text-slate-800">{{ $user->role->label() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Approved On</span>
                    <span class="text-slate-700">{{ $user->reviewed_at?->format('M d, Y') ?? '—' }}</span>
                </div>
                @if ($user->reviewer)
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Approved By</span>
                        <span class="text-slate-700">{{ $user->reviewer->name }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
