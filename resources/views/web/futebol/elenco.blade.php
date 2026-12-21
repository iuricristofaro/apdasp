@extends('web.layouts.app')

@section('content')
<style>
    .elenco-secao { margin-bottom: 2.5rem; }
    .elenco-secao h2 { color: #0b2f63; font-weight: 800; margin: 0 0 1rem; }
    .elenco-grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1.1rem; }
    .jogador { background: #fff; border: 1px solid #d9dee8; border-radius: 8px; padding: 1.4rem 1rem; text-align: center; }
    .jogador .circulo {
        position: relative; width: 104px; height: 104px; margin: 0 auto .9rem; border-radius: 50%;
        background: #1557a8; border: 4px solid #ffe600; color: #fff; font-size: 2.4rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
    }
    .jogador .circulo img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block; }
    .jogador .camisa {
        position: absolute; right: -6px; bottom: -6px; min-width: 32px; height: 32px; padding: 0 6px;
        border-radius: 16px; background: #1557a8; border: 3px solid #ffe600; color: #fff;
        font-size: .95rem; line-height: 26px; text-align: center;
    }
    .jogador .nome { font-weight: 700; margin: 0; color: #0b1f3f; }
    .jogador .funcao { margin: .15rem 0 0; font-size: .9rem; color: #55607a; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Futebol › Elenco</nav>
    <h1>Elenco</h1>
    <p>Os jogadores e a comissão técnica da equipe de futebol.</p>
</section>

<section class="container py-5">
    @forelse ($secoes as $secao)
        <div class="elenco-secao">
            <h2>{{ $secao['titulo'] }}</h2>
            <div class="elenco-grade">
                @foreach ($secao['membros'] as $membro)
                    <article class="jogador">
                        <div class="circulo">
                            @if ($membro->mini_url)
                                <img src="{{ $membro->mini_url }}" alt="Foto de {{ $membro->nome }}" loading="lazy">
                                @if ($membro->numero !== null)
                                    <span class="camisa" aria-label="Camisa {{ $membro->numero }}">{{ $membro->numero }}</span>
                                @endif
                            @else
                                {{ $membro->numero ?? $membro->inicial }}
                            @endif
                        </div>
                        <p class="nome">{{ $membro->nome }}</p>
                        <p class="funcao">{{ $membro->rotulo }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    @empty
        <p class="text-muted">O elenco será publicado em breve.</p>
    @endforelse
</section>
@endsection
