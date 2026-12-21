@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Multimídia › <a href="{{ route('noticias') }}">Notícias</a></nav>
    <h1>{{ $noticia->titulo }}</h1>
    <p>{{ $noticia->data_publicacao->format('d/m/Y') }}</p>
</section>

<section class="container py-5">
    <article class="noticia-texto">
        @if ($noticia->capa_url)
            <img src="{{ $noticia->capa_url }}" alt="" class="noticia-foto">
        @endif

        @foreach (preg_split('/\R{2,}/', trim($noticia->conteudo)) as $paragrafo)
            <p>{!! nl2br(e($paragrafo)) !!}</p>
        @endforeach

        <p class="mt-4"><a href="{{ route('noticias') }}">← Todas as notícias</a></p>
    </article>

    @if ($outras->isNotEmpty())
        <h2 class="mt-5">Outras notícias</h2>
        <div class="noticias-grid">
            @foreach ($outras as $outra)
                <article class="noticia-card">
                    <a href="{{ route('noticias.show', $outra->slug) }}" class="noticia-capa" tabindex="-1" aria-hidden="true">
                        @if ($outra->capa_mini_url)
                            <img src="{{ $outra->capa_mini_url }}" alt="" loading="lazy">
                        @else
                            <span class="noticia-sem-capa"></span>
                        @endif
                    </a>
                    <div class="noticia-corpo">
                        <time datetime="{{ $outra->data_publicacao->format('Y-m-d') }}">
                            {{ $outra->data_publicacao->format('d/m/Y') }}
                        </time>
                        <h2><a href="{{ route('noticias.show', $outra->slug) }}">{{ $outra->titulo }}</a></h2>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
