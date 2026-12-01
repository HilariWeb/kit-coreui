@if ($paginator->hasPages())
    <nav class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 w-100" role="navigation" aria-label="Navegación de páginas">
        <!-- Record Counter Left -->
        <div class="text-body-secondary small">
            Mostrando <b>{{ $paginator->firstItem() ?? 0 }}</b> a <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> resultados
        </div>

        <!-- Pagination Buttons Right -->
        <ul class="pagination pagination-sm mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&laquo; Anterior</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&laquo; Anterior</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">Siguiente &raquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">Siguiente &raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@else
    <div class="d-flex justify-content-between align-items-center w-100 text-body-secondary small">
        <div>
            Mostrando <b>{{ $paginator->firstItem() ?? 0 }}</b> a <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> resultados
        </div>
    </div>
@endif
