@if ($paginator->hasPages())
<nav class="pagination" aria-label="Pagination">
    <span class="pagination__info">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} sur {{ $paginator->total() }}</span>
    @if ($paginator->onFirstPage())
        <span class="page inactif">‹</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Précédent">‹</a>
    @endif
    @foreach ($elements as $element)
        @if (is_string($element))<span class="page inactif">{{ $element }}</span>@endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="page courante" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Suivant">›</a>
    @else
        <span class="page inactif">›</span>
    @endif
</nav>
@endif
