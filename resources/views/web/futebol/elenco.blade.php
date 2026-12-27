@extends('web.layouts.app')

@section('content')
<style>
    .atl-secao { margin-bottom: 2.5rem; }
    .atl-secao > h2 { color: #0b2f63; font-weight: 800; margin: 0 0 1rem; }
    .atl-grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1.1rem; }

    .atl-card { background: #fff; border: 1px solid #d9dee8; border-radius: 8px; padding: 1.4rem 1rem; text-align: center; }

    /* wrapper: só posiciona a camisa; a foto fica no círculo com overflow cortado */
    .atl-foto-box { position: relative; width: 104px; height: 104px; margin: 0 auto .9rem; }
    .atl-foto { width: 104px; height: 104px; box-sizing: border-box; border-radius: 50%; overflow: hidden;
                background: #1557a8; border: 4px solid #ffe600; color: #fff; font-size: 2.4rem; font-weight: 800;
                display: flex; align-items: center; justify-content: center; }
    .atl-foto img { display: block; width: 100%; height: 100%; max-width: none; object-fit: cover; object-position: center 20%; }
    .atl-camisa { position: absolute; right: -6px; bottom: -6px; min-width: 32px; height: 32px; padding: 0 6px; box-sizing: border-box;
                  border-radius: 16px; background: #1557a8; border: 3px solid #ffe600; color: #fff;
                  font-size: .95rem; font-weight: 700; line-height: 26px; text-align: center; }

    .atl-nome { font-weight: 700; margin: 0; color: #0b1f3f; }
    .atl-funcao { margin: .15rem 0 0; font-size: .9rem; color: #55607a; }
</style>

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Futebol<span>›</span>Elenco</div>
        <h1>Elenco</h1>
        <p>Os jogadores e a comissão técnica da equipe de futebol.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @forelse ($secoes as $secao)
            <div class="atl-secao">
                <h2>{{ $secao['titulo'] }}</h2>
                <div class="atl-grade">
                    @foreach ($secao['membros'] as $membro)
                        <article class="atl-card">
                            <div class="atl-foto-box">
                                <div class="atl-foto">
                                    @if ($membro->mini_url)
                                        <img src="{{ $membro->mini_url }}" alt="Foto de {{ $membro->nome }}" loading="lazy">
                                    @else
                                        {{ $membro->numero ?? $membro->inicial }}
                                    @endif
                                </div>
                                @if ($membro->mini_url && $membro->numero !== null)
                                    <span class="atl-camisa" aria-label="Camisa {{ $membro->numero }}">{{ $membro->numero }}</span>
                                @endif
                            </div>
                            <p class="atl-nome">{{ $membro->nome }}</p>
                            <p class="atl-funcao">{{ $membro->rotulo }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        @empty
            <p>O elenco será publicado em breve.</p>
        @endforelse
    </div>
</section>
@endsection
