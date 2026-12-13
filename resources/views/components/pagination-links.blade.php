@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="inline-flex items-center rounded-lg border border-slate-200 bg-white overflow-hidden divide-x divide-slate-200 text-xs font-medium">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="px-3 py-1.5 text-slate-400 cursor-not-allowed select-none">
                &laquo; Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 text-slate-700 hover:bg-slate-100 transition">
                &laquo; Previous
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-disabled="true" class="px-2.5 py-1.5 text-slate-400 select-none">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="px-3 py-1.5 bg-civic-900 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 text-slate-700 hover:bg-slate-100 transition">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 text-slate-700 hover:bg-slate-100 transition">
                Next &raquo;
            </a>
        @else
            <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="px-3 py-1.5 text-slate-400 cursor-not-allowed select-none">
                Next &raquo;
            </span>
        @endif
    </nav>
@endif
