@extends('web.layouts.app')

@section('content')
<style>
.lightbox { position: fixed; inset: 0; margin: auto; border: 0; padding: 0;
            background: #0b1f3f; color: #fff; border-radius: 10px;
            width: fit-content; max-width: 94vw; max-height: 94vh; overflow: hidden; }
.lightbox::backdrop { background: rgba(0,0,0,.85); }
.lightbox img { display: block; max-width: 94vw; max-height: 80vh; width: auto; height: auto; object-fit: contain; margin: 0 auto; }
.lightbox-legenda { margin: 0; padding: .7rem 1rem; text-align: center; font-size: .95rem; }
.lightbox-legenda:empty { display: none; }
.lightbox-fechar { all: unset; cursor: pointer; position: absolute; top: .5rem; right: .5rem; z-index: 1;
                    width: 2.4rem; height: 2.4rem; display: flex; align-items: center; justify-content: center;
                    font-size: 1.6rem; line-height: 1; border-radius: 50%;
                    background: rgba(11,31,63,.85); color: #fff; }
.lightbox-fechar:hover, .lightbox-fechar:focus-visible { background: #ffe600; color: #0b2f63; }

.paginacao { display: flex; flex-wrap: wrap; justify-content: center; gap: .4rem; margin: 2rem 0 .6rem; }
.paginacao a, .paginacao span { min-width: 2.6rem; padding: .5rem .9rem; text-align: center; border: 1px solid #1557a8;
                                 border-radius: 999px; font-weight: 700; text-decoration: none; color: #1557a8; background: #fff; }
.paginacao a:hover, .paginacao a:focus-visible { background: #1557a8; color: #fff; }
.paginacao .ativo { background: #0b2f63; border-color: #0b2f63; color: #fff; }
.paginacao .desativado { border-color: #cbd5e1; color: #94a3b8; }
.paginacao-info { text-align: center; color: #4a5568; font-size: .9rem; margin: 0 0 2rem; }
</style>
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
        {{ $fotos->links('vendor.pagination.apdasp') }}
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
