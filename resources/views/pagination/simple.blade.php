@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $from = max(1, $current - 2);
        $to = min($last, $current + 2);
    @endphp
    <nav class="pager" aria-label="Lapozás">
        @if ($paginator->onFirstPage())
            <span class="disabled">‹ Előző</span>
        @else
            <a href="{{ $paginator->url($current - 1) }}">‹ Előző</a>
        @endif

        @if ($from > 1)
            <a href="{{ $paginator->url(1) }}">1</a>
            @if ($from > 2) <span class="disabled">…</span> @endif
        @endif

        @for ($page = $from; $page <= $to; $page++)
            @if ($page === $current)
                <span class="current">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endfor

        @if ($to < $last)
            @if ($to < $last - 1) <span class="disabled">…</span> @endif
            <a href="{{ $paginator->url($last) }}">{{ $last }}</a>
        @endif

        @if ($current < $last)
            <a href="{{ $paginator->url($current + 1) }}">Következő ›</a>
        @else
            <span class="disabled">Következő ›</span>
        @endif
    </nav>
@endif
