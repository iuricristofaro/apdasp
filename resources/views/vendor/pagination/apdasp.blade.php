@if ($paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="desativado" aria-disabled="true">‹ Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Anterior</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="desativado">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ativo" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Ir para a página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Próximo ›</a>
        @else
            <span class="desativado" aria-disabled="true">Próximo ›</span>
        @endif
    </nav>
    <p class="paginacao-info">
        Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} de {{ $paginator->total() }} fotos
    </p>
@endif