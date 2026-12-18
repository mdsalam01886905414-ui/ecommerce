@if($paginator->hasPages())
<nav class="pager" aria-label="পৃষ্ঠা">
    @if($paginator->onFirstPage())<span class="btn btn-ghost btn-sm is-disabled" aria-disabled="true">আগের</span>
    @else<a class="btn btn-ghost btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">আগের</a>@endif
    <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a class="btn btn-ghost btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">পরের</a>
    @else<span class="btn btn-ghost btn-sm is-disabled" aria-disabled="true">পরের</span>@endif
</nav>
@endif
