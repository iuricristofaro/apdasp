@extends('web.layouts.app')

@section('content')
@include('web.noticias.partials.noticias-css')

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas">
            <a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span><a href="{{ route('noticias') }}">Notícias</a>
        </div>
        <h1>{{ $noticia->titulo }}</h1>
        <p><time datetime="{{ $noticia->data_publicacao->format('Y-m-d') }}">{{ $noticia->data_publicacao->format('d/m/Y') }}</time></p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <article class="noticia-texto">
            @if ($noticia->capa_url)
                <img src="{{ $noticia->capa_url }}" alt="" class="noticia-foto">
            @endif

            @foreach (preg_split('/\R{2,}/', trim($noticia->conteudo)) as $paragrafo)
                <p>{!! nl2br(e($paragrafo)) !!}</p>
            @endforeach

            <a href="{{ route('noticias') }}" class="noticia-voltar">← Todas as notícias</a>
        </article>

        @if ($outras->isNotEmpty())
            <div class="noticias-outras">
                <h2>Outras notícias</h2>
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
                                <h3 style="font-size:1.2rem;font-weight:800;line-height:1.3;margin:0 0 .5rem">
                                    <a href="{{ route('noticias.show', $outra->slug) }}" style="color:#0b1f3f;text-decoration:none">{{ $outra->titulo }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
