@props(['status'])

@php
    $value = is_object($status) && property_exists($status, 'value') ? $status->value : (string) $status;
    $label = is_object($status) && method_exists($status, 'label') ? $status->label() : ucfirst(str_replace('_', ' ', $value));

    $classes = match ($value) {
        'approved', 'active', 'ongoing' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'pending', 'upcoming' => 'bg-amber-50 text-amber-800 border-amber-200',
        'rejected', 'disqualified', 'soft_deleted' => 'bg-rose-50 text-rose-700 border-rose-200',
        'inactive', 'withdrawn', 'archived' => 'bg-slate-100 text-slate-700 border-slate-200',
        'completed' => 'bg-civic-50 text-civic-800 border-civic-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {$classes}"]) }}>
    {{ $label }}
</span>
