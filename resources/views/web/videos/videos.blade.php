@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Vídeos em Libras</div>
        <h1>Vídeos em Libras</h1>
        <p>Conteúdo em Libras, com legendas em português.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
    <!-- Para colocar um vídeo do YouTube dentro de .tela:
            <iframe src="https://www.youtube.com/embed/ID_DO_VIDEO" title="Título do vídeo" allowfullscreen></iframe> -->
    <div class="cartoes">
        @forelse ($videos as $video)
            <article class="video"><div class="tela">Vídeo {{ $loop->iteration }}</div><h3>{{ $video->titulo }}</h3><p>{{ $video->descricao }}</p></article>
        @empty
            <p>Nenhum vídeo disponível.</p>
        @endforelse
    </div>

    </div>
</section>

<script>
    // Troca a miniatura pelo player do YouTube só quando clicam.
    document.querySelectorAll('.video-thumb').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var iframe = document.createElement('iframe');
            iframe.src = btn.dataset.embed;
            iframe.title = btn.getAttribute('aria-label');
            iframe.allow = 'accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen';
            iframe.allowFullscreen = true;
            iframe.className = 'video-frame';
            btn.replaceWith(iframe);
        });
    });
</script>
@endsection