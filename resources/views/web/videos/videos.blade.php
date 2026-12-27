@extends('web.layouts.app')

@section('content')
<style>
    .video .tela { position: relative; overflow: hidden; }
    .video-thumb { all: unset; cursor: pointer; position: absolute; inset: 0; display: block; }
    .video-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .video-thumb:focus-visible { outline: 3px solid #ffe600; outline-offset: -3px; }
    .video-play { position: absolute; inset: 0; margin: auto; width: 56px; height: 56px; border-radius: 50%;
                  background: rgba(255,230,0,.95); color: #0b2f63; display: flex; align-items: center;
                  justify-content: center; font-size: 1.4rem; padding-left: 4px; }

    .lightbox { position: fixed; inset: 0; margin: auto; border: 0; padding: 0;
                background: #0b1f3f; color: #fff; border-radius: 10px;
                width: min(720px, 94vw); max-height: 94vh; overflow: hidden; }
    .lightbox::backdrop { background: rgba(0,0,0,.8); }
    .lightbox-topo { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .7rem 1rem; }
    .lightbox-fechar { all: unset; cursor: pointer; font-size: 1.3rem; line-height: 1; padding: .4rem .6rem; border-radius: 6px; }
    .lightbox-fechar:hover, .lightbox-fechar:focus-visible { background: #ffe600; color: #0b2f63; }
    .lightbox-player { aspect-ratio: 16 / 9; background: #000; }
    .lightbox-player iframe { width: 100%; height: 100%; border: 0; display: block; }
</style>
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Vídeos em Libras</div>
        <h1>Vídeos em Libras</h1>
        <p>Conteúdo em Libras, com legendas em português.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
    @if ($videos->isEmpty())
        <p>Nenhum vídeo cadastrado.</p>
    @else
        <div class="cartoes">
            @foreach ($videos as $video)
                @php
                    $link = $video->video_url ?? $video->url ?? $video->link ?? '';
                    $yt = null;
                    if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $link, $m)) {
                        $yt = $m[1];
                    }
                @endphp
                <article class="video">
                    <div class="tela">
                        @if ($yt)
                            <button type="button" class="video-thumb"
                                    data-embed="https://www.youtube-nocookie.com/embed/{{ $yt }}?autoplay=1&rel=0"
                                    data-titulo="{{ $video->titulo }}"
                                    aria-label="Assistir: {{ $video->titulo }}">
                                <img src="https://img.youtube.com/vi/{{ $yt }}/hqdefault.jpg" alt="" loading="lazy">
                                <span class="video-play" aria-hidden="true">▶</span>
                            </button>
                        @elseif ($link)
                            <a href="{{ $link }}" target="_blank" rel="noopener">Assistir ao vídeo</a>
                        @else
                            <span>Vídeo em breve</span>
                        @endif
                    </div>
                    <h3>{{ $video->titulo }}</h3>
                    <p>{{ $video->descricao ?: 'Em Libras, com legenda em português.' }}</p>
                </article>
            @endforeach
        </div>

        <dialog id="lightbox-video" class="lightbox" aria-labelledby="lightbox-titulo">
            <div class="lightbox-topo">
                <strong id="lightbox-titulo"></strong>
                <button type="button" class="lightbox-fechar" aria-label="Fechar vídeo">✕</button>
            </div>
            <div class="lightbox-player"></div>
        </dialog>
    @endif
        </div>
</section>

<script>
    (function () {
        var dialogo = document.getElementById('lightbox-video');
        if (!dialogo) return;
        var player = dialogo.querySelector('.lightbox-player');
        var titulo = document.getElementById('lightbox-titulo');
        var ultimoBotao = null;

        document.querySelectorAll('.video-thumb').forEach(function (btn) {
            btn.addEventListener('click', function () {
                ultimoBotao = btn;
                titulo.textContent = btn.dataset.titulo || '';

                var iframe = document.createElement('iframe');
                iframe.src = btn.dataset.embed;
                iframe.title = btn.dataset.titulo || 'Vídeo';
                iframe.allow = 'accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen';
                iframe.allowFullscreen = true;
                player.appendChild(iframe);

                dialogo.showModal();
            });
        });

        dialogo.querySelector('.lightbox-fechar').addEventListener('click', function () {
            dialogo.close();
        });

        // Clique fora da caixa (no fundo escuro) também fecha.
        dialogo.addEventListener('click', function (e) {
            if (e.target === dialogo) dialogo.close();
        });

        // Esc, botão X e clique fora passam por aqui: remove o player e devolve o foco.
        dialogo.addEventListener('close', function () {
            player.innerHTML = '';
            if (ultimoBotao) ultimoBotao.focus();
        });
    })();
</script>
@endsection