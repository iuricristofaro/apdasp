@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>{{ $pagina->titulo }}</div>
        <h1>{{ $pagina->titulo }}</h1>
        <p>{{ $pagina->subtitulo }}</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="texto">
            <h2>{{ $pagina->titulo_secao }}</h2>
            <p>{!! nl2br(e($pagina->texto_fundacao)) !!}</p>
            <p>{!! nl2br(e($pagina->texto_atual)) !!}</p>
        </div>

        <div class="grade-3">
            <div class="caixa"><h3>Missão</h3><p>{!! nl2br(e($pagina->missao)) !!}</p></div>
            <div class="caixa amarela"><h3>Visão</h3><p>{!! nl2br(e($pagina->visao)) !!}</p></div>
            <div class="caixa"><h3>Valores</h3><p>{!! nl2br(e($pagina->valores)) !!}</p></div>
        </div>

        @if ($pagina->cta_titulo)
            <div class="chamada">
                <h2>{{ $pagina->cta_titulo }}</h2>
                @if ($pagina->cta_botao)
                    <a class="botao" href="{{ $pagina->cta_url }}">{{ $pagina->cta_botao }}</a>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection