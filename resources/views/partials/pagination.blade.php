@if ($paginator->hasPages())
    <nav class="pagination" aria-label="{{ __('Pages') }}">
        @if ($paginator->onFirstPage())
            <span class="button button-quiet disabled">‹ {{ __('Previous') }}</span>
        @else
            <a class="button button-quiet" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ {{ __('Previous') }}</a>
        @endif
        <span class="muted small">{{ __('Page :page', ['page' => $paginator->currentPage()]) }}</span>
        @if ($paginator->hasMorePages())
            <a class="button button-quiet" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('Next') }} ›</a>
        @else
            <span class="button button-quiet disabled">{{ __('Next') }} ›</span>
        @endif
    </nav>
@endif
