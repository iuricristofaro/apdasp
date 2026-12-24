@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Galeria de fotos</div>
        <h1>Galeria de fotos</h1>
        <p>Momentos dos jogos, eventos e ações da associação.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
    <div class="albuns">
        <a href="{{ route('galeria-de-fotos') }}" aria-current="true" class="{{ $categoria ? '' : 'ativo' }}">Todas</a>
        <a href="{{ route('galeria-de-fotos', ['categoria' => 'Futebol']) }}" class="{{ $categoria === 'Futebol' ? 'ativo' : '' }}">Futebol</a>
        <a href="{{ route('galeria-de-fotos', ['categoria' => 'Eventos']) }}" class="{{ $categoria === 'Eventos' ? 'ativo' : '' }}">Eventos</a>
        <a href="{{ route('galeria-de-fotos', ['categoria' => 'Ações sociais']) }}" class="{{ $categoria === 'Ações sociais' ? 'ativo' : '' }}">Ações sociais</a>
        <a href="{{ route('galeria-de-fotos', ['categoria' => 'Festas']) }}" class="{{ $categoria === 'Festas' ? 'ativo' : '' }}">Festas</a>
    </div>
    <!-- Troque cada .foto-item por <a href="img/galeria/foto.jpg"><img src="img/galeria/foto-pequena.jpg" alt="Descrição da foto"></a> -->
    <div class="galeria">
        @forelse ($fotos as $foto)
            <figure>
                <div class="foto-item">
                    <a href="{{ $foto->imagem_url }}" class="galeria-link" data-legenda="{{ $foto->legenda }}">
                        <img src="{{ $foto->miniatura_url }}" alt="{{ $foto->legenda ?: 'Foto da galeria da APDASP' }}" loading="lazy">
                    </a>
                </div>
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
    </div>

    </div>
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
