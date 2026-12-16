@if ($paginator->hasPages())
    <nav class="pager" aria-label="Seiten">
        @if ($paginator->onFirstPage())
            <span class="btn btn--disabled" aria-disabled="true">« Zurück</span>
        @else
            <a class="btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">« Zurück</a>
        @endif
        <span>Seite {{ $paginator->currentPage() }} von {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Weiter »</a>
        @else
            <span class="btn btn--disabled" aria-disabled="true">Weiter »</span>
        @endif
    </nav>
@endif
