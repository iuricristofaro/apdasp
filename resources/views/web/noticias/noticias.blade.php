@extends('web.layouts.app')

@section('content')
@include('web.noticias.partials.noticias-css')

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Notícias</div>
        <h1>Notícias</h1>
        <p>Fique por dentro do que acontece na APDASP.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($noticias->isEmpty())
            <p>Nenhuma notícia publicada por enquanto.</p>
        @else
            <div class="noticias-grid">
                @foreach ($noticias as $noticia)
                    <article class="noticia-card">
                        <a href="{{ route('noticias.show', $noticia->slug) }}" class="noticia-capa" tabindex="-1" aria-hidden="true">
                            @if ($noticia->capa_mini_url)
                                <img src="{{ $noticia->capa_mini_url }}" alt="" loading="lazy">
                            @else
                                <span class="noticia-sem-capa"></span>
                            @endif
                        </a>
                        <div class="noticia-corpo">
                            <time datetime="{{ $noticia->data_publicacao->format('Y-m-d') }}">
                                {{ $noticia->data_publicacao->format('d/m/Y') }}
                            </time>
                            <h2><a href="{{ route('noticias.show', $noticia->slug) }}">{{ $noticia->titulo }}</a></h2>
                            @if ($noticia->resumo)
                                <p>{{ $noticia->resumo }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($noticias->hasPages())
                {{ $noticias->links('vendor.pagination.apdasp', ['item' => 'notícias']) }}
            @endif
        @endif
    </div>
</section>
@endsection
