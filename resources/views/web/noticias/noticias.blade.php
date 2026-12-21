@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Multimídia › Notícias</nav>
    <h1>Notícias</h1>
    <p>Fique por dentro do que acontece na APDASP.</p>
</section>

<section class="container py-5">
    <div class="noticias-grid">
        @forelse ($noticias as $noticia)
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
        @empty
            <p>Nenhuma notícia publicada por enquanto.</p>
        @endforelse
    </div>

    @if ($noticias->hasPages())
        <div class="mt-4">{{ $noticias->links() }}</div>
    @endif
</section>
@endsection
