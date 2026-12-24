@extends('web.layouts.app')

@section('content')
@php
    $linkGaleria = \Illuminate\Support\Facades\Route::has('galeria') ? route('galeria') : url('/galeria');
    $linkLibras  = \Illuminate\Support\Facades\Route::has('videos') ? route('videos') : url('/videos-em-libras');
@endphp

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Futebol<span>›</span>Fotos e vídeos</div>
        <h1>Fotos e vídeos</h1>
        <p>Imagens e melhores momentos do futebol da APDASP.</p>
    </div>
</header>

<section class="secao">
    <div class="container">

        <div class="secao-cabeca"><h2>Fotos</h2><a href="{{ $linkGaleria }}">Galeria completa</a></div>

        @forelse ($fotos as $foto)
            @if ($loop->first) <div class="galeria" style="margin-bottom:2.5rem"> @endif
            <figure>
                <a href="{{ $foto->imagem_url }}" target="_blank" rel="noopener">
                    <div class="foto-item"><img src="{{ $foto->mini_url }}" alt="{{ $foto->titulo }}" loading="lazy"></div>
                </a>
                <figcaption>{{ $foto->titulo }}</figcaption>
            </figure>
            @if ($loop->last) </div> @endif
        @empty
            <p class="legenda" style="margin-bottom:2.5rem">As fotos serão publicadas em breve.</p>
        @endforelse

        <div class="secao-cabeca"><h2>Vídeos</h2><a href="{{ $linkLibras }}">Vídeos em Libras</a></div>

        @forelse ($videos as $video)
            @if ($loop->first) <div class="cartoes"> @endif
            <article class="video">
                <div class="tela">
                    @if ($video->youtube_id)
                        <iframe src="https://www.youtube-nocookie.com/embed/{{ $video->youtube_id }}"
                                title="{{ $video->titulo }}" loading="lazy" allowfullscreen></iframe>
                    @else
                        <a href="{{ $video->video_url }}" target="_blank" rel="noopener" aria-label="Assistir: {{ $video->titulo }}"
                           style="display:block;width:100%;height:100%;color:inherit;text-decoration:none">
                            @if ($video->capa_url)
                                <img src="{{ $video->capa_url }}" alt="" loading="lazy">
                            @else
                                Assistir
                            @endif
                        </a>
                    @endif
                </div>
                <h3>{{ $video->titulo }}</h3>
                @if ($video->descricao)
                    <p>{{ $video->descricao }}</p>
                @endif
            </article>
            @if ($loop->last) </div> @endif
        @empty
            <p class="legenda">Os vídeos serão publicados em breve.</p>
        @endforelse

    </div>
</section>
@endsection