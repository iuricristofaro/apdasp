@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Multimídia › Vídeos em Libras</nav>
    <h1>Vídeos em Libras</h1>
    <p>Conteúdo em Libras, com legendas em português.</p>
</section>

<section class="container py-5">
    <div class="videos-grid">
        @forelse ($videos as $video)
            <article class="video-card">
                <button type="button" class="video-thumb" data-embed="{{ $video->embed_url }}"
                        aria-label="Reproduzir: {{ $video->titulo }}"
                        style="background-image:url('{{ $video->miniatura }}')">
                    <span class="video-play" aria-hidden="true">▶</span>
                </button>
                <h3>{{ $video->titulo }}</h3>
                @if ($video->descricao)
                    <p>{{ $video->descricao }}</p>
                @endif
            </article>
        @empty
            <p>Vídeos em atualização.</p>
        @endforelse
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