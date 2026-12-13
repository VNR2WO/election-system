@props(['paginator', 'perPageOptions' => [5, 10, 15, 25, 50]])

@php
    $currentPerPage = $paginator->perPage();
    $preservedQuery = request()->except(['page', 'per_page']);
    $selectId = 'per_page_'.md5(url()->full());
@endphp

<div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-600">
    <div class="flex flex-wrap items-center gap-4">
        <div>
            @if ($paginator->total() > 0)
                Showing <span class="font-semibold text-slate-900">{{ $paginator->firstItem() }}</span>
                to <span class="font-semibold text-slate-900">{{ $paginator->lastItem() }}</span>
                of <span class="font-semibold text-slate-900">{{ $paginator->total() }}</span> results
            @else
                Showing <span class="font-semibold text-slate-900">0</span> results
            @endif
        </div>

        <form method="GET" action="{{ url()->current() }}" class="inline-flex items-center gap-2">
            @foreach ($preservedQuery as $key => $value)
                @if (is_array($value))
                    @foreach ($value as $item)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach

            <label for="{{ $selectId }}" class="text-slate-500">Per page:</label>
            <select id="{{ $selectId }}"
                    name="per_page"
                    onchange="this.form.submit()"
                    class="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs font-medium text-slate-700 focus:border-civic-700 focus:outline-none">
                @foreach ($perPageOptions as $option)
                    <option value="{{ $option }}" @selected($currentPerPage === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div>
        @if ($paginator->hasPages())
            {{ $paginator->onEachSide(1)->links('components.pagination-links') }}
        @else
            <nav class="inline-flex items-center rounded-lg border border-slate-200 bg-white overflow-hidden divide-x divide-slate-200 text-xs font-medium" aria-label="Pagination Navigation">
                <span class="px-3 py-1.5 text-slate-400 cursor-not-allowed select-none">&laquo; Previous</span>
                <span class="px-3 py-1.5 bg-civic-900 text-white font-semibold">1</span>
                <span class="px-3 py-1.5 text-slate-400 cursor-not-allowed select-none">Next &raquo;</span>
            </nav>
        @endif
    </div>
</div>
