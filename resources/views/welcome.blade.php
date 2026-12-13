<x-guest-layout title="Nationwide Philippine Election Candidate Management System">
    <div class="max-w-5xl mx-auto w-full grid lg:grid-cols-5 gap-8 items-center">
        <div class="lg:col-span-3 space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-civic-100 text-civic-900 text-xs font-semibold uppercase tracking-wider">
                Republic of the Philippines &bull; PSGC-Integrated Registry
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold text-civic-950 tracking-tight leading-tight">
                {{ $siteName }}
            </h1>
            <p class="text-slate-600 text-base leading-relaxed">
                A centralized, role-governed platform for encoding, reviewing, and managing Philippine election candidates across all 17 regions, 81 provinces, 1,634 cities and municipalities, and 42,046 barangays.
            </p>

            <div class="grid sm:grid-cols-3 gap-4 pt-2">
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <div class="text-xs font-semibold text-civic-700 uppercase">All Election Levels</div>
                    <p class="mt-1 text-sm text-slate-600">National, Regional, Provincial, City, Municipal, and Barangay.</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <div class="text-xs font-semibold text-civic-700 uppercase">Verified Accounts</div>
                    <p class="mt-1 text-sm text-slate-600">Public encoder registrations are reviewed by administrators before login.</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <div class="text-xs font-semibold text-civic-700 uppercase">Audit Trail</div>
                    <p class="mt-1 text-sm text-slate-600">Full status history, deletion approval workflow, and activity logs.</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-lg bg-civic-900 text-white font-semibold text-sm hover:bg-civic-800 transition shadow-sm">
                        Open Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-lg bg-civic-900 text-white font-semibold text-sm hover:bg-civic-800 transition shadow-sm">
                        Sign In to Portal
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-white border border-slate-300 text-slate-800 font-semibold text-sm hover:bg-slate-50 transition">
                        Register Encoder Account
                    </a>
                @endauth
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-civic-950">System Governance &amp; Workflow</h2>
            <ol class="space-y-3 text-sm text-slate-600">
                <li class="flex gap-3">
                    <span class="w-6 h-6 rounded-full bg-civic-900 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                    <span>Field encoders register online and wait for administrator verification.</span>
                </li>
                <li class="flex gap-3">
                    <span class="w-6 h-6 rounded-full bg-civic-900 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                    <span>Approved users encode candidates with full education, employment, party, and PSGC geography.</span>
                </li>
                <li class="flex gap-3">
                    <span class="w-6 h-6 rounded-full bg-civic-900 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                    <span>Ownership isolation ensures encoders access only their own candidate records.</span>
                </li>
                <li class="flex gap-3">
                    <span class="w-6 h-6 rounded-full bg-civic-900 text-white text-xs font-bold flex items-center justify-center shrink-0">4</span>
                    <span>Candidate deletions require a formal reason and administrator approval with audit remarks.</span>
                </li>
            </ol>
        </div>
    </div>
</x-guest-layout>
