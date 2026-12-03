@php
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $startPage = max(1, min($currentPage - 2, $lastPage - 4));
    $endPage = min($lastPage, $startPage + 4);
@endphp

<div class="kp-pager">
    <div class="kp-pager-summary">
        Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }}
    </div>

    @if ($paginator->hasPages())
        <nav class="kp-pagination" role="navigation" aria-label="Pagination Navigation">
            <div class="kp-pagination-links">
                @if ($paginator->onFirstPage())
                    <span class="kp-page is-disabled" aria-disabled="true" aria-label="Sebelumnya">‹</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">‹</a>
                @endif

                @if ($startPage > 1)
                    @if (1 == $currentPage)
                        <span class="kp-page is-active" aria-current="page">1</span>
                    @else
                        <a href="{{ $paginator->url(1) }}" aria-label="Halaman 1">1</a>
                    @endif
                    @if ($startPage > 2)
                        <span class="kp-ellipsis" aria-hidden="true">…</span>
                    @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page == $currentPage)
                        <span class="kp-page is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($endPage < $lastPage)
                    @if ($endPage < $lastPage - 1)
                        <span class="kp-ellipsis" aria-hidden="true">…</span>
                    @endif
                    @if ($lastPage == $currentPage)
                        <span class="kp-page is-active" aria-current="page">{{ $lastPage }}</span>
                    @else
                        <a href="{{ $paginator->url($lastPage) }}" aria-label="Halaman {{ $lastPage }}">{{ $lastPage }}</a>
                    @endif
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">›</a>
                @else
                    <span class="kp-page is-disabled" aria-disabled="true" aria-label="Berikutnya">›</span>
                @endif
            </div>
        </nav>
    @endif
</div>
