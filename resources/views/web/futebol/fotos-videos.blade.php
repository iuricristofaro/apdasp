@extends('web.layouts.app')

@section('content')
<style>
    .fv-titulo { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; border-bottom: 3px solid #ffe600; padding-bottom: .5rem; margin: 2.5rem 0 1.4rem; }
    .fv-titulo:first-child { margin-top: 0; }
    .fv-titulo h2 { margin: 0; font-size: 2rem; font-weight: 800; color: #0b2f63; }
    .fv-titulo a { color: #1557a8; }
    .fv-fotos { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.1rem; }
    .fv-videos { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.4rem; }
    .fv-item { margin: 0; }
    .fv-img { display: block; position: relative; aspect-ratio: 4 / 3; border-radius: 8px; overflow: hidden;
              background: linear-gradient(135deg, #1557a8, #0b2f63); }
    .fv-video .fv-img { aspect-ratio: 16 / 9; }
    .fv-img img { width: 100%; height: 100%; max-width: none; object-fit: cover; display: block; }
    a.fv-img, button.fv-img { cursor: zoom-in; }
    button.fv-img { all: unset; box-sizing: border-box; display: block; position: relative; width: 100%; aspect-ratio: 16 / 9;
                    border-radius: 8px; overflow: hidden; cursor: pointer; background: linear-gradient(135deg, #1557a8, #0b2f63); }
    .fv-img:focus-visible { outline: 3px solid #ffe600; outline-offset: 2px; }
    .fv-play { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
    .fv-play span { width: 56px; height: 56px; border-radius: 50%; background: rgba(255,230,0,.95); color: #0b2f63;
                    display: flex; align-items: center; justify-content: center; font-size: 1.4rem; padding-left: 4px; }
    .fv-leg { font-size: .85rem; color: #4a5568; margin-top: .4rem; }
    .fv-video h3 { font-size: 1.05rem; font-weight: 800; margin: .7rem 0 .2rem; color: #0b1f3f; }
    .fv-video p { font-size: .85rem; color: #4a5568; margin: 0; }
    .fv-vazio { color: #4a5568; }

    /* Lightbox (foto e vídeo) */
    .lightbox { position: fixed; inset: 0; margin: auto; border: 0; padding: 0; background: #0b1f3f; color: #fff;
                border-radius: 10px; width: fit-content; max-width: 94vw; max-height: 94vh; overflow: hidden; }
    .lightbox::backdrop { background: rgba(0,0,0,.85); }
    .lightbox-fechar { all: unset; cursor: pointer; position: absolute; top: .5rem; right: .5rem; z-index: 2;
                       width: 2.4rem; height: 2.4rem; display: flex; align-items: center; justify-content: center;
                       font-size: 1.6rem; line-height: 1; border-radius: 50%; background: rgba(11,31,63,.85); color: #fff; }
    .lightbox-fechar:hover, .lightbox-fechar:focus-visible { background: #ffe600; color: #0b2f63; }
    .lightbox-foto img { display: block; max-width: 94vw; max-height: 80vh; width: auto; height: auto; object-fit: contain; margin: 0 auto; }
    .lightbox-video { width: min(860px, 94vw); }
    .lightbox-video .lb-player { aspect-ratio: 16 / 9; background: #000; }
    .lightbox-video .lb-player iframe { width: 100%; height: 100%; border: 0; display: block; }
    .lb-legenda { margin: 0; padding: .7rem 3rem .8rem 1rem; font-size: .95rem; }
    .lb-legenda:empty { display: none; }
</style>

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
        <div class="fv-titulo">
            <h2>Fotos</h2>
            <a href="{{ $linkGaleria }}">Galeria completa</a>
        </div>

        @if ($fotos->isEmpty())
            <p class="fv-vazio">As fotos serão publicadas em breve.</p>
        @else
            <div class="fv-fotos">
                @foreach ($fotos as $foto)
                    <figure class="fv-item">
                        <a href="{{ $foto->imagem_url }}" class="fv-img js-foto" data-legenda="{{ $foto->titulo }}">
                            <img src="{{ $foto->mini_url }}" alt="{{ $foto->titulo ?: 'Foto do futebol da APDASP' }}" loading="lazy">
                        </a>
                        @if ($foto->titulo)
                            <figcaption class="fv-leg">{{ $foto->titulo }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif

        <div class="fv-titulo">
            <h2>Vídeos</h2>
            <a href="{{ $linkLibras }}">Vídeos em Libras</a>
        </div>

        @if ($videos->isEmpty())
            <p class="fv-vazio">Os vídeos serão publicados em breve.</p>
        @else
            <div class="fv-videos">
                @foreach ($videos as $video)
                    <article class="fv-item fv-video">
                        @if ($video->youtube_id)
                            <button type="button" class="fv-img js-video"
                                    data-embed="https://www.youtube-nocookie.com/embed/{{ $video->youtube_id }}?autoplay=1&rel=0&cc_load_policy=1"
                                    data-titulo="{{ $video->titulo }}"
                                    aria-label="Assistir: {{ $video->titulo }}">
                                @if ($video->capa_url)
                                    <img src="{{ $video->capa_url }}" alt="" loading="lazy">
                                @endif
                                <span class="fv-play" aria-hidden="true"><span>▶</span></span>
                            </button>
                        @else
                            <a href="{{ $video->video_url }}" target="_blank" rel="noopener" class="fv-img"
                               aria-label="Assistir: {{ $video->titulo }}">
                                @if ($video->capa_url)
                                    <img src="{{ $video->capa_url }}" alt="" loading="lazy">
                                @endif
                                <span class="fv-play" aria-hidden="true"><span>▶</span></span>
                            </a>
                        @endif
                        <h3>{{ $video->titulo }}</h3>
                        @if ($video->descricao)
                            <p>{{ $video->descricao }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Foto ampliada --}}
<dialog id="lb-foto" class="lightbox lightbox-foto" aria-label="Foto ampliada">
    <button type="button" class="lightbox-fechar" aria-label="Fechar foto">×</button>
    <img src="" alt="">
    <p class="lb-legenda"></p>
</dialog>

{{-- Vídeo --}}
<dialog id="lb-video" class="lightbox lightbox-video" aria-labelledby="lb-video-titulo">
    <button type="button" class="lightbox-fechar" aria-label="Fechar vídeo">×</button>
    <p class="lb-legenda" id="lb-video-titulo"></p>
    <div class="lb-player"></div>
</dialog>

<script>
    (function () {
        function suporta(d) { return d && typeof d.showModal === 'function'; }

        // Fecha pelo X, pelo clique no fundo escuro e pela tecla Esc.
        function ligarFechar(d, aoFechar) {
            d.addEventListener('click', function (e) {
                if (e.target === d || e.target.classList.contains('lightbox-fechar')) d.close();
            });
            d.addEventListener('close', aoFechar);
        }

        /* ---------- Fotos ---------- */
        var dFoto = document.getElementById('lb-foto');
        if (suporta(dFoto)) {
            var img = dFoto.querySelector('img');
            var legendaFoto = dFoto.querySelector('.lb-legenda');
            var ultimaFoto = null;

            document.querySelectorAll('.js-foto').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    ultimaFoto = link;
                    img.src = link.href;
                    img.alt = link.dataset.legenda || 'Foto do futebol da APDASP';
                    legendaFoto.textContent = link.dataset.legenda || '';
                    dFoto.showModal();
                });
            });

            ligarFechar(dFoto, function () {
                img.removeAttribute('src');
                if (ultimaFoto) ultimaFoto.focus();
            });
        }

        /* ---------- Vídeos ---------- */
        var dVideo = document.getElementById('lb-video');
        if (suporta(dVideo)) {
            var player = dVideo.querySelector('.lb-player');
            var tituloVideo = document.getElementById('lb-video-titulo');
            var ultimoVideo = null;

            document.querySelectorAll('.js-video').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    ultimoVideo = btn;
                    tituloVideo.textContent = btn.dataset.titulo || '';

                    var iframe = document.createElement('iframe');
                    iframe.src = btn.dataset.embed;
                    iframe.title = btn.dataset.titulo || 'Vídeo';
                    iframe.allow = 'accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen';
                    iframe.allowFullscreen = true;
                    player.appendChild(iframe);

                    dVideo.showModal();
                });
            });

            ligarFechar(dVideo, function () {
                player.innerHTML = '';   // remove o player: o vídeo para de tocar
                if (ultimoVideo) ultimoVideo.focus();
            });
        }
    })();
</script>
@endsection
