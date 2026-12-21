@extends('web.layouts.app')

@section('content')
<style>
    .fv-titulo { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; border-bottom: 3px solid #ffe600; padding-bottom: .5rem; margin: 2.5rem 0 1.4rem; }
    .fv-titulo h2 { margin: 0; font-size: 2rem; font-weight: 800; color: #0b2f63; }
    .fv-titulo a { color: #1557a8; }
    .fv-fotos { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.1rem; }
    .fv-videos { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.4rem; }
    .fv-item { margin: 0; }
    .fv-item a { text-decoration: none; color: inherit; display: block; }
    .fv-img { aspect-ratio: 4 / 3; border-radius: 8px; overflow: hidden; background: linear-gradient(135deg, #1557a8, #0b2f63); position: relative; }
    .fv-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .fv-video .fv-img { aspect-ratio: 16 / 9; }
    .fv-play { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
    .fv-play span { width: 56px; height: 56px; border-radius: 50%; background: rgba(255,230,0,.95); color: #0b2f63; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; padding-left: 4px; }
    .fv-item figcaption.leg { font-size: .85rem; color: #4a5568; margin-top: .4rem; }
    .fv-video h3 { font-size: 1.05rem; font-weight: 800; margin: .7rem 0 .2rem; color: #0b1f3f; }
    .fv-video p { font-size: .85rem; color: #4a5568; margin: 0; }
</style>

@php
    $linkGaleria = \Illuminate\Support\Facades\Route::has('galeria') ? route('galeria') : url('/galeria');
    $linkLibras  = \Illuminate\Support\Facades\Route::has('videos') ? route('videos') : url('/videos-em-libras');
@endphp

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Futebol › Fotos e vídeos</nav>
    <h1>Fotos e vídeos</h1>
    <p>Imagens e melhores momentos do futebol da APDASP.</p>
</section>

<section class="container pb-5">
    <div class="fv-titulo">
        <h2>Fotos</h2>
        <a href="{{ $linkGaleria }}">Galeria completa</a>
    </div>

    @forelse ($fotos as $foto)
        @if ($loop->first) <div class="fv-fotos"> @endif
        <figure class="fv-item">
            <a href="{{ $foto->imagem_url }}" target="_blank" rel="noopener">
                <div class="fv-img"><img src="{{ $foto->mini_url }}" alt="{{ $foto->titulo }}" loading="lazy"></div>
            </a>
            <figcaption class="leg">{{ $foto->titulo }}</figcaption>
        </figure>
        @if ($loop->last) </div> @endif
    @empty
        <p class="text-muted">As fotos serão publicadas em breve.</p>
    @endforelse

    <div class="fv-titulo">
        <h2>Vídeos</h2>
        <a href="{{ $linkLibras }}">Vídeos em Libras</a>
    </div>

    @forelse ($videos as $video)
        @if ($loop->first) <div class="fv-videos"> @endif
        <article class="fv-item fv-video">
            <a href="{{ $video->video_url }}" target="_blank" rel="noopener" aria-label="Assistir: {{ $video->titulo }}">
                <div class="fv-img">
                    @if ($video->capa_url)
                        <img src="{{ $video->capa_url }}" alt="" loading="lazy">
                    @endif
                    <div class="fv-play"><span aria-hidden="true">▶</span></div>
                </div>
                <h3>{{ $video->titulo }}</h3>
            </a>
            @if ($video->descricao)
                <p>{{ $video->descricao }}</p>
            @endif
        </article>
        @if ($loop->last) </div> @endif
    @empty
        <p class="text-muted">Os vídeos serão publicados em breve.</p>
    @endforelse
</section>
@endsection
