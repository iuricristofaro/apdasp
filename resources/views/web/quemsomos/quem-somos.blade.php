@extends('admin.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › {{ $pagina->titulo }}</nav>
    <h1>{{ $pagina->titulo }}</h1>
    <p>{{ $pagina->subtitulo }}</p>
</section>

<section class="container">
    <h2>{{ $pagina->titulo_secao }}</h2>
    <p>{!! nl2br(e($pagina->texto_fundacao)) !!}</p>
    <p>{!! nl2br(e($pagina->texto_atual)) !!}</p>

    <div class="cards">
        <article class="card"><h3>Missão</h3><p>{!! nl2br(e($pagina->missao)) !!}</p></article>
        <article class="card"><h3>Visão</h3><p>{!! nl2br(e($pagina->visao)) !!}</p></article>
        <article class="card"><h3>Valores</h3><p>{!! nl2br(e($pagina->valores)) !!}</p></article>
    </div>

    @if ($pagina->cta_titulo)
        <div class="cta">
            <h3>{{ $pagina->cta_titulo }}</h3>
            @if ($pagina->cta_botao)
                <a href="{{ $pagina->cta_url }}" class="btn">{{ $pagina->cta_botao }}</a>
            @endif
        </div>
    @endif
</section>
@endsection