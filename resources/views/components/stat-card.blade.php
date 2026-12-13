@props(['label', 'value', 'subtitle' => null, 'href' => null, 'accent' => 'navy'])

@php
    $accentRing = match ($accent) {
        'amber' => 'border-l-4 border-l-amber-500',
        'emerald' => 'border-l-4 border-l-emerald-600',
        'rose' => 'border-l-4 border-l-rose-600',
        default => 'border-l-4 border-l-civic-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "bg-white rounded-xl border border-slate-200 shadow-xs p-5 {$accentRing}"]) }}>
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</div>
    <div class="mt-2 flex items-baseline justify-between gap-2">
        <div class="text-3xl font-bold text-slate-900">{{ $value }}</div>
        @if ($href)
            <a href="{{ $href }}" class="text-xs font-medium text-civic-700 hover:text-civic-900 underline underline-offset-2">
                View &rarr;
            </a>
        @endif
    </div>
    @if ($subtitle)
        <div class="mt-1 text-xs text-slate-500">{{ $subtitle }}</div>
    @endif
</div>
