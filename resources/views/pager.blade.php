@if ($items->hasPages())
    <p>
        @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
        @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
    </p>
@endif
