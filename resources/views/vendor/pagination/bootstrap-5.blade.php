@if ($paginator->hasPages())
<nav>
    <ul class="pagination pagination-sm justify-content-center">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link bg-dark border-secondary text-secondary">&laquo;</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link bg-dark border-secondary text-white" href="{{ $paginator->previousPageUrl() }}">&laquo;</a>
            </li>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-item disabled">
                    <span class="page-link bg-dark border-secondary text-secondary">{{ $element }}</span>
                </li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active">
                            <span class="page-link" style="background:#e50914;border-color:#e50914;">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link bg-dark border-secondary text-white" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link bg-dark border-secondary text-white" href="{{ $paginator->nextPageUrl() }}">&raquo;</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link bg-dark border-secondary text-secondary">&raquo;</span>
            </li>
        @endif
    </ul>
</nav>
@endif
