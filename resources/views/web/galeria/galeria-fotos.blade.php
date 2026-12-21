@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Multimídia › Galeria de fotos</nav>
    <h1>Galeria de fotos</h1>
    <p>Momentos dos jogos, eventos e ações da associação.</p>
</section>

<section class="container py-5">

    {{-- Filtros --}}
    <nav class="galeria-filtros" aria-label="Filtrar por categoria">
        <a href="{{ route('galeria-fotos') }}" class="chip {{ $categoria ? '' : 'ativo' }}">Todas</a>
        @foreach ($categorias as $cat)
            <a href="{{ route('galeria-fotos', ['categoria' => $cat]) }}"
               class="chip {{ $categoria === $cat ? 'ativo' : '' }}">{{ $cat }}</a>
        @endforeach
    </nav>

    {{-- Grade --}}
    <div class="galeria-grid">
        @forelse ($fotos as $foto)
            <figure class="galeria-item">
                <a href="{{ $foto->imagem_url }}" class="galeria-link"
                   data-legenda="{{ $foto->legenda }}">
                    <img src="{{ $foto->miniatura_url }}" alt="{{ $foto->legenda ?: 'Foto da galeria da APDASP' }}"
                         loading="lazy">
                </a>
                @if ($foto->legenda)
                    <figcaption>{{ $foto->legenda }}</figcaption>
                @endif
            </figure>
        @empty
            <p>Nenhuma foto nesta categoria por enquanto.</p>
        @endforelse
    </div>

    @if ($fotos->hasPages())
        <div class="mt-4">{{ $fotos->links() }}</div>
    @endif
</section>

{{-- Foto ampliada --}}
<dialog id="lightbox" class="lightbox">
    <button type="button" class="lightbox-fechar" aria-label="Fechar">×</button>
    <img src="" alt="">
    <p class="lightbox-legenda"></p>
</dialog>

<script>
    (function () {
        var caixa = document.getElementById('lightbox');
        if (!caixa || typeof caixa.showModal !== 'function') return;   // sem suporte: abre a foto em outra página

        var img = caixa.querySelector('img');
        var legenda = caixa.querySelector('.lightbox-legenda');

        document.querySelectorAll('.galeria-link').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                img.src = link.href;
                img.alt = link.dataset.legenda || 'Foto da galeria';
                legenda.textContent = link.dataset.legenda || '';
                caixa.showModal();
            });
        });

        // Fecha ao clicar fora da foto ou no X
        caixa.addEventListener('click', function (e) {
            if (e.target === caixa || e.target.classList.contains('lightbox-fechar')) caixa.close();
        });
        caixa.addEventListener('close', function () { img.src = ''; });
    })();
</script>
@endsection
