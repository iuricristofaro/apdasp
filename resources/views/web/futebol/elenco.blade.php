@extends('web.layouts.app')

@section('content')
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
        <h2 class="posicao-titulo">{{ $secao['titulo'] }}</h2>
        <div class="diretoria">
            @foreach ($secao['membros'] as $membro)
                <article class="membro">
                    <div class="numero">
                            @if ($membro->mini_url)
                                <img src="{{ $membro->mini_url }}" alt="Foto de {{ $membro->nome }}" loading="lazy">
                                @if ($membro->numero !== null)
                                    <span class="camisa" aria-label="Camisa {{ $membro->numero }}">{{ $membro->numero }}</span>
                                @endif
                            @else
                                {{ $membro->numero ?? $membro->inicial }}
                            @endif
                    </div>
                    <h3>{{ $membro->nome }}</h3>
                    <p>{{ $membro->rotulo }}</p>
                </article>
            @endforeach
        </div>
        @empty
        <p class="text-muted">O elenco será publicado em breve.</p>
        @endforelse
    </div>
</section>
@endsection
