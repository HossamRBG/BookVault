@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <span class="muted">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }}
            of {{ $paginator->total() }}
        </span>

        <div class="pagination-actions">
            @if ($paginator->onFirstPage())
                <span class="page-button disabled">Previous</span>
            @else
                <a class="page-button" href="{{ $paginator->previousPageUrl() }}">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="page-button" href="{{ $paginator->nextPageUrl() }}">Next</a>
            @else
                <span class="page-button disabled">Next</span>
            @endif
        </div>
    </nav>
@endif