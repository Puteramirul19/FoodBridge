@if ($paginator->hasPages())
    <nav aria-label="{{ __('app.pages') }}" class="mt-6 flex items-center justify-between gap-4">
        @if ($paginator->onFirstPage())<span></span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-quiet"><x-icon name="arrow-left"/> {{ __('app.previous') }}</a>@endif
        <span class="text-muted">{{ __('app.page_of', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-quiet">{{ __('app.next') }} <x-icon name="arrow-right"/></a>@else<span></span>@endif
    </nav>
@endif
