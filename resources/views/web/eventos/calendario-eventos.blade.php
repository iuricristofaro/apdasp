@extends('web.layouts.app')

@section('content')
@php
    $cats = \App\Models\EventoCalendario::CATEGORIAS;
    $hojeMes = now()->format('Y-m');
@endphp
<style>
    .cal-barra { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin: 2rem 0 1rem; }
    .cal-nav { display: flex; align-items: center; gap: .6rem; }
    .cal-nav h2 { margin: 0 .4rem; font-size: 1.25rem; font-weight: 800; color: #0b2f63; }
    .cal-btn { border: 1px solid #1557a8; color: #0b2f63; background: #fff; border-radius: 6px; padding: .3rem .8rem; text-decoration: none; font-weight: 600; }
    .cal-btn:hover { background: #eef3fb; }
    .cal-filtros { display: flex; gap: .5rem; flex-wrap: wrap; }
    .cal-filtro { border: 1px solid #1557a8; border-radius: 999px; padding: .3rem 1rem; text-decoration: none; color: #0b2f63; font-weight: 600; background: #fff; }
    .cal-filtro.ativo { background: #1557a8; color: #fff; }

    .cal-rolagem { overflow-x: auto; }
    .cal-grade { width: 100%; min-width: 640px; border-collapse: collapse; table-layout: fixed; }
    .cal-grade th { background: #1557a8; color: #fff; text-align: center; padding: .5rem; font-size: .8rem; border: 1px solid #1557a8; }
    .cal-grade td { height: 96px; vertical-align: top; border: 1px solid #c9d3e3; padding: .35rem; background: #fff; }
    .cal-grade td.fora { background: #eef2f9; }
    .cal-grade td.fora .num { color: #6b7a90; }
    .cal-grade td.hoje { outline: 3px solid #ffe600; outline-offset: -3px; }
    .num { font-weight: 800; font-size: .8rem; display: inline-block; margin-bottom: .25rem; color: #0b1f3f; }
    td.hoje .num { background: #1557a8; color: #fff; border-radius: 50%; min-width: 1.5rem; height: 1.5rem; line-height: 1.5rem; text-align: center; }
    .chip { display: block; font-size: .68rem; font-weight: 700; padding: 2px 5px; margin-bottom: 3px; border-radius: 3px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; color: #fff; background: #1557a8; }
    .chip.futebol { background: #ffe600; color: #0b1f3f; }
    .chip.cultura { background: #fff; color: #1557a8; border: 1px solid #1557a8; }
    .chip.associacao { background: #0b2f63; }

    .ev-titulo { margin: 2.5rem 0 1.2rem; border-bottom: 3px solid #ffe600; padding-bottom: .4rem; font-size: 1.9rem; font-weight: 800; color: #0b2f63; }
    .ev-item { display: flex; align-items: center; gap: 1rem; border: 1px solid #d9dee8; border-left: 6px solid #0b2f63; border-radius: 6px; padding: .8rem 1rem; margin-bottom: .8rem; background: #fff; }
    .ev-data { background: #1557a8; color: #fff; text-align: center; border-radius: 4px; padding: .4rem .7rem; min-width: 58px; line-height: 1.1; }
    .ev-data strong { display: block; font-size: 1.4rem; }
    .ev-data small { font-size: .7rem; font-weight: 700; }
    .ev-corpo { flex: 1; }
    .ev-corpo h3 { margin: 0; font-size: 1rem; font-weight: 800; color: #0b1f3f; }
    .ev-corpo p { margin: 0; font-size: .8rem; color: #1557a8; }
    .ev-pill { background: #eef2f9; color: #0b2f63; border-radius: 999px; padding: .15rem .7rem; font-size: .72rem; font-weight: 700; white-space: nowrap; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Calendário de Eventos</nav>
    <h1>Calendário de eventos</h1>
    <p>Jogos, encontros, ações sociais e reuniões da APDASP.</p>
</section>

<section class="container pb-5">
    <div class="cal-barra">
        <div class="cal-nav">
            <a class="cal-btn" href="{{ route('eventos.calendario', array_filter(['mes' => $anterior, 'categoria' => $categoria])) }}" aria-label="Mês anterior">‹</a>
            <h2>{{ $titulo }}</h2>
            <a class="cal-btn" href="{{ route('eventos.calendario', array_filter(['mes' => $proximo, 'categoria' => $categoria])) }}" aria-label="Próximo mês">›</a>
            <a class="cal-btn" href="{{ route('eventos.calendario', array_filter(['categoria' => $categoria])) }}">Hoje</a>
        </div>
        <div class="cal-filtros">
            <a class="cal-filtro {{ ! $categoria ? 'ativo' : '' }}"
               href="{{ route('eventos.calendario', array_filter(['mes' => request('mes')])) }}">Todos</a>
            @foreach ($cats as $valor => $rotulo)
                <a class="cal-filtro {{ $categoria === $valor ? 'ativo' : '' }}"
                   href="{{ route('eventos.calendario', array_filter(['mes' => request('mes'), 'categoria' => $valor])) }}">{{ $rotulo }}</a>
            @endforeach
        </div>
    </div>

    <div class="cal-rolagem">
        <table class="cal-grade">
            <thead>
                <tr>
                    @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $d)
                        <th>{{ $d }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($semanas as $semana)
                    <tr>
                        @foreach ($semana as $dia)
                            <td class="{{ $dia['no_mes'] ? '' : 'fora' }} {{ $dia['hoje'] ? 'hoje' : '' }}">
                                <span class="num">{{ $dia['dia'] }}</span>
                                @foreach ($dia['eventos'] as $ev)
                                    <span class="chip {{ $ev->categoria }}"
                                          title="{{ $ev->titulo }} · {{ $ev->detalhe }}">{{ $ev->titulo }}</span>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="ev-titulo">Eventos de {{ $nomeMes }}</h2>

    @forelse ($doMes as $ev)
        <article class="ev-item">
            <div class="ev-data">
                <strong>{{ $ev->data_inicio->format('d') }}</strong>
                <small>{{ \App\Support\CalendarioMes::MESES_ABREV[(int) $ev->data_inicio->format('n')] }}</small>
            </div>
            <div class="ev-corpo">
                <h3>{{ $ev->titulo }}</h3>
                <p>{{ $ev->detalhe }}@if ($ev->data_fim && $ev->data_fim->ne($ev->data_inicio)) · até {{ $ev->data_fim->format('d/m') }}@endif</p>
            </div>
            <span class="ev-pill">{{ $ev->categoria_rotulo }}</span>
        </article>
    @empty
        <p class="text-muted">Nenhum evento marcado para este mês.</p>
    @endforelse
</section>
@endsection
