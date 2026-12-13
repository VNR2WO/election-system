<x-app-layout title="My Profile" heading="My Profile">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-base font-semibold text-civic-950 mb-4">Account Information</h2>

            <form method="POST" action="{{ route($user->isAdmin() ? 'admin.profile.update' : 'user.profile.update') }}" enctype="multipart/form-data"
                  data-profile-form class="space-y-4">
                @csrf
                @method('PUT')

                <div class="pb-4 border-b border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-800">Profile Photo</h3>
                    <p class="mt-1 text-xs text-slate-500">Upload a JPG, PNG, or WebP image up to 2 MB, or use your camera.</p>

                    <div class="mt-4 flex flex-col sm:flex-row sm:items-start gap-5">
                        <div class="w-28 h-28 rounded-full border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center shrink-0">
                            <img data-photo-preview
                                 src="{{ route($user->isAdmin() ? 'admin.profile.photo' : 'user.profile.photo') }}"
                                 alt="{{ $user->name }}"
                                 class="w-full h-full object-cover">
                            <span data-photo-placeholder class="hidden text-xs text-slate-400 text-center px-3">
                                No Photo
                            </span>
                        </div>

                        <div class="flex-1 space-y-3">
                            <button type="button" data-camera-open data-camera-filename="profile-photo.jpg" data-camera-facing-mode="user"
                                    aria-controls="profile-camera-container"
                                    class="rounded-lg border border-civic-700 px-4 py-2 text-sm font-medium text-civic-700 hover:bg-civic-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition cursor-pointer">
                                Use Camera
                            </button>

                            <div id="profile-camera-container" data-camera-container class="hidden space-y-3">
                                <video data-camera-video autoplay muted playsinline aria-label="Live profile photo preview"
                                       class="mx-auto aspect-square w-full max-w-xs rounded-lg bg-black object-cover"></video>
                                <div class="flex flex-wrap justify-center gap-3">
                                    <button type="button" data-camera-capture disabled
                                            class="rounded-lg bg-civic-800 px-4 py-2 text-sm font-semibold text-white hover:bg-civic-900 disabled:cursor-not-allowed disabled:opacity-50 transition cursor-pointer">
                                        Capture Photo
                                    </button>
                                    <button type="button" data-camera-close
                                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                                        Close Camera
                                    </button>
                                </div>
                            </div>

                            <p data-camera-message role="status" aria-live="polite" class="hidden text-xs"></p>

                            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-photo-input
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-civic-50 file:text-civic-800 hover:file:bg-civic-100">

                            @if ($user->photo)
                                <label class="inline-flex items-center gap-2 text-xs text-rose-700">
                                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                                    <span>Remove existing photo</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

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
                    <button type="submit" data-profile-upload-submit
                            class="px-5 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition cursor-pointer">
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

    <div data-profile-upload-loading aria-hidden="true" role="status" aria-live="polite"
         class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm">
        <div class="flex flex-col items-center gap-4 rounded-2xl bg-white px-8 py-7 shadow-xl">
            <div class="w-10 h-10 rounded-full border-4 border-civic-100 border-t-civic-800 animate-spin" aria-hidden="true"></div>
            <div class="text-center">
                <p class="font-semibold text-civic-950">Uploading profile photo</p>
                <p class="mt-1 text-xs text-slate-500">Please wait while your profile is being updated...</p>
            </div>
        </div>
    </div>
</x-app-layout>
