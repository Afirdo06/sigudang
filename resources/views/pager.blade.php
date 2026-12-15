@if ($items->hasPages())
    <nav class="d-flex justify-content-between align-items-center gap-2 mt-3" aria-label="Halaman">
        @if ($items->previousPageUrl())
            <a class="btn btn-outline-primary btn-sm" href="{{ $items->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @else
            <span></span>
        @endif
        <small class="text-body-secondary">Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</small>
        @if ($items->nextPageUrl())
            <a class="btn btn-outline-primary btn-sm" href="{{ $items->nextPageUrl() }}">Berikutnya &raquo;</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
