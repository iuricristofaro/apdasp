@extends('web.layouts.app')

@section('content')
@php
    $linkResultados = \Illuminate\Support\Facades\Route::has('resultados') ? route('resultados') : url('/resultados');
@endphp

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Esporte<span>›</span>Campeonatos</div>
        <h1>Campeonatos</h1>
        <p>Competições em andamento e próximas edições.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="secao-cabeca">
            <h2>Próximos campeonatos</h2>
        </div>

        @if ($campeonatos->isEmpty())
            <p>Nenhum campeonato marcado por enquanto. Volte em breve.</p>
        @else
            <ul class="eventos">
                @foreach ($campeonatos as $c)
                    <li class="evento">
                        <div class="evento-data"><strong>{{ $c->dia }}</strong><span>{{ $c->mes }}</span></div>
                        <div>
                            <h3>{{ $c->titulo }}</h3>
                            <p>{{ $c->detalhe }}</p>
                        </div>
                        @if ($c->modalidade)
                            <span class="etiqueta">{{ $c->modalidade->nome }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        <br>
        <p>Resultados das rodadas na página <a href="{{ $linkResultados }}">Resultados</a>.</p>
    </div>
</section>
@endsection
