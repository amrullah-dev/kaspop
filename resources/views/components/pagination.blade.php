@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman transaksi">
        @if ($paginator->previousPageUrl())
            <a class="chip" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif
        <span class="pagination__status">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->nextPageUrl())
            <a class="chip" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @endif
    </nav>
@endif
