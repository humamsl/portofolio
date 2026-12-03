@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost is-disabled"><i class="ri-arrow-left-s-line"></i>Sebelumnya</span>
        @else
            <a class="btn btn-ghost" rel="prev" href="{{ $paginator->previousPageUrl() }}"><i class="ri-arrow-left-s-line"></i>Sebelumnya</a>
        @endif
        <span class="text-sm text-slate-500">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn btn-ghost" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya<i class="ri-arrow-right-s-line"></i></a>
        @else
            <span class="btn btn-ghost is-disabled">Berikutnya<i class="ri-arrow-right-s-line"></i></span>
        @endif
    </nav>
@endif
