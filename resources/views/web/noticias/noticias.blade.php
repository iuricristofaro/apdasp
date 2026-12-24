@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Notícias</div>
        <h1>Notícias</h1>
        <p>Fique por dentro do que acontece na APDASP.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
        @forelse ($noticias as $noticia)
            <article class="noticia">
                <div class="capa">Foto da matéria</div>
                <div class="texto-card"><span class="data">{{ $noticia->data_publicacao->format('d/m/Y') }}</span>
                    <h3><a href="{{ route('noticias.show', $noticia->slug) }}">{{ $noticia->titulo }}</a></h3>
                    @if ($noticia->resumo)
                        <p>{{ $noticia->resumo }}</p>
                    @endif
                </div>
            </article>
        @empty
            <p>Nenhuma notícia publicada por enquanto.</p>
        @endforelse
    </div>
</section>
@endsection
