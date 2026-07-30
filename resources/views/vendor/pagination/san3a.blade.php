@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 13.5px;">
        <div style="color: #64748b; font-weight: 700;">
            {!! __('Showing') !!}
            @if ($paginator->firstItem())
                <span style="font-weight: 900; color: var(--san3a-blue);">{{ number_format($paginator->firstItem()) }}</span>
                {!! __('to') !!}
                <span style="font-weight: 900; color: var(--san3a-blue);">{{ number_format($paginator->lastItem()) }}</span>
            @else
                {{ number_format($paginator->count()) }}
            @endif
            {!! __('of') !!}
            <span style="font-weight: 900; color: var(--san3a-blue);">{{ number_format($paginator->total()) }}</span>
            {!! __('results') !!}
        </div>

        <div style="display: flex; gap: 6px; align-items: center;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-bg); color: #cbd5e1; font-weight: 700; cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-right"></i> السابق
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-sky-soft); color: var(--san3a-blue); font-weight: 800; text-decoration: none; transition: all 0.2s;">
                    <i class="fa-solid fa-chevron-right"></i> السابق
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span style="padding: 8px 12px; color: #94a3b8; font-weight: 800;">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-blue); color: white; font-weight: 900; box-shadow: 0 4px 12px rgba(10, 61, 145, 0.3);">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-surface); border: 1px solid var(--san3a-border); color: var(--san3a-text); font-weight: 700; text-decoration: none;">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-sky-soft); color: var(--san3a-blue); font-weight: 800; text-decoration: none; transition: all 0.2s;">
                    التالي <i class="fa-solid fa-chevron-left"></i>
                </a>
            @else
                <span style="padding: 8px 14px; border-radius: 12px; background: var(--san3a-bg); color: #cbd5e1; font-weight: 700; cursor: not-allowed;">
                    التالي <i class="fa-solid fa-chevron-left"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
