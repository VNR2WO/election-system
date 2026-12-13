<x-guest-layout title="Register Encoder Account">
    <div class="max-w-4xl w-full mx-auto bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-civic-950">Create Encoder Account</h1>
            <p class="mt-1 text-sm text-slate-600">New registrations remain pending until approved by an administrator.</p>
        </div>

        @if ($registrationNotice)
            <div class="mb-5 rounded-xl border border-civic-200 bg-civic-50 px-4 py-3 text-xs text-civic-900">
                {{ $registrationNotice }}
            </div>
        @endif

        <x-flash-messages />

        <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data"
              class="grid lg:grid-cols-5 gap-6 lg:gap-8">
            @csrf

            <div class="lg:col-span-3 space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                            Show
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                        <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password confirmation" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-sm font-medium text-civic-700 hover:text-civic-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-civic-700 cursor-pointer">
                            Show
                        </button>
                    </div>
                </div>

                <p class="text-xs leading-relaxed text-slate-500">
                    By submitting this registration, you acknowledge that your personal information will be processed
                    according to the
                    <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener"
                       class="font-medium text-civic-700 hover:text-civic-900 hover:underline">
                        Privacy Policy
                    </a>,
                    in accordance with Republic Act No. 10173 (Data Privacy Act of 2012).
                </p>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-civic-900 text-white font-semibold text-sm hover:bg-civic-800 transition cursor-pointer">
                    Submit Registration
                </button>
            </div>

            <div class="lg:col-span-2 lg:border-l lg:border-slate-200 lg:pl-8">
                <label class="block text-sm font-medium text-slate-700 mb-3">Profile Photo (Optional)</label>
                <div class="flex flex-col items-center gap-4">
                    <div class="w-36 h-36 rounded-xl border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center shrink-0">
                        <img data-photo-preview src="" alt="Profile photo preview"
                             class="hidden w-full h-full object-cover">
                        <span data-photo-placeholder class="text-xs text-slate-400 text-center px-3">
                            No Photo
                        </span>
                    </div>

                    <button type="button" data-camera-open data-camera-filename="encoder-photo.jpg" data-camera-facing-mode="user"
                            aria-controls="encoder-camera-container"
                            class="rounded-lg border border-civic-700 px-4 py-2 text-sm font-medium text-civic-700 hover:bg-civic-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition cursor-pointer">
                        Take a Picture
                    </button>

                    <div id="encoder-camera-container" data-camera-container class="hidden w-full space-y-3">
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

                    <p data-camera-message role="status" aria-live="polite" class="hidden w-full text-center text-xs"></p>

                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-photo-input
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-civic-50 file:text-civic-800 hover:file:bg-civic-100">
                    <p class="text-xs text-slate-500 text-center">JPG, PNG, or WebP up to 2 MB.</p>
                </div>
            </div>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 text-center text-sm text-slate-600">
            Already approved?
            <a href="{{ route('login') }}" class="font-semibold text-civic-700 hover:text-civic-900">
                Sign in instead
            </a>
        </div>
    </div>
</x-guest-layout>
