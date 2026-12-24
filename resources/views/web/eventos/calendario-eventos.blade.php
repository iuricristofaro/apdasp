@extends('web.layouts.app')

@section('content')
{{-- Usa as classes do public/css/styles.css do site (cal-*, evento, etiqueta, secao...). Não tem CSS próprio. --}}
@php
    $cats = \App\Models\EventoCalendario::CATEGORIAS;
@endphp

<section class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Calendário de Eventos</div>
        <h1>Calendário de eventos</h1>
        <p>Jogos, encontros, ações sociais e reuniões da APDASP.</p>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="cal-barra">
            <div class="cal-nav">
                <a class="cal-btn" type="button" data-nav href="{{ route('calendario-de-eventos', ['mes' => $anterior]) }}" aria-label="Mês anterior">‹</a>
                <h2>{{ $titulo }}</h2>
                <a class="cal-btn" data-nav href="{{ route('calendario-de-eventos', ['mes' => $proximo]) }}" aria-label="Próximo mês">›</a>
                <a class="cal-btn" data-nav href="{{ route('calendario-de-eventos') }}" style="display:inline-flex;align-items:center;text-decoration:none">Hoje</a>
            </div>

            <div class="cal-filtros" id="calFiltros" role="group" aria-label="Filtrar por tipo">
                <button type="button" data-cat="todos" aria-pressed="true">Todos</button>
                @foreach ($cats as $valor => $rotulo)
                    <button type="button" data-cat="{{ $valor }}" aria-pressed="false">{{ $rotulo }}</button>
                @endforeach
            </div>
        </div>

        <div class="cal-grade" role="grid" aria-label="{{ $titulo }}">
            @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $d)
                <div class="cal-dia-semana" role="columnheader">{{ $d }}</div>
            @endforeach

            @foreach ($semanas as $semana)
                @foreach ($semana as $dia)
                    <div class="cal-celula {{ $dia['no_mes'] ? '' : 'fora' }} {{ $dia['hoje'] ? 'hoje' : '' }}" role="gridcell">
                        <span class="cal-num">{{ $dia['dia'] }}</span>
                        @foreach ($dia['eventos'] as $ev)
                            <span class="cal-chip {{ $ev->categoria }}" data-cat="{{ $ev->categoria }}"
                                  title="{{ $ev->titulo }} · {{ $ev->detalhe }}">{{ $ev->titulo }}</span>
                        @endforeach
                    </div>
                @endforeach
            @endforeach
        </div>

        <div class="cal-lista">
            <div class="secao-cabeca"><h2>Eventos de {{ $nomeMes }}</h2></div>

            @if ($doMes->isNotEmpty())
                <ul class="eventos">
                    @foreach ($doMes as $ev)
                        <li class="evento cat-{{ $ev->categoria }}" data-cat="{{ $ev->categoria }}">
                            <div class="evento-data">
                                <b>{{ $ev->data_inicio->format('d') }}</b>
                                <small>{{ \App\Support\CalendarioMes::MESES_ABREV[(int) $ev->data_inicio->format('n')] }}</small>
                            </div>
                            <div>
                                <h3>{{ $ev->titulo }}</h3>
                                <p>{{ $ev->detalhe }}@if ($ev->data_fim && $ev->data_fim->ne($ev->data_inicio)) · até {{ $ev->data_fim->format('d/m') }}@endif</p>
                            </div>
                            <span class="etiqueta">{{ $ev->categoria_rotulo }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="cal-vazio">Nenhum evento marcado para este mês.</p>
            @endif
            <p class="cal-vazio" id="evVazio" hidden>Nenhum evento deste tipo neste mês.</p>
        </div>
    </div>
</section>

<script>
    (function () {
        var grupo = document.getElementById('calFiltros');
        var botoes = grupo.querySelectorAll('button');
        var itens = document.querySelectorAll('.cal-chip[data-cat], .evento[data-cat]');
        var vazio = document.getElementById('evVazio');
        var navs = document.querySelectorAll('a[data-nav]');
        var validas = Array.prototype.map.call(botoes, function (b) { return b.dataset.cat; });

        function aplicar(cat) {
            if (validas.indexOf(cat) === -1) { cat = 'todos'; }
            botoes.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.cat === cat ? 'true' : 'false'); });

            var naLista = 0;
            itens.forEach(function (el) {
                var mostrar = cat === 'todos' || el.dataset.cat === cat;
                el.style.display = mostrar ? '' : 'none';
                if (mostrar && el.classList.contains('evento')) { naLista++; }
            });
            if (vazio) { vazio.hidden = ! (cat !== 'todos' && naLista === 0 && document.querySelector('.evento')); }

            // mantém o filtro ao trocar de mês
            navs.forEach(function (a) {
                var u = new URL(a.href, location.href);
                if (cat === 'todos') { u.searchParams.delete('categoria'); } else { u.searchParams.set('categoria', cat); }
                a.href = u.pathname + u.search;
            });
            var atual = new URL(location.href);
            if (cat === 'todos') { atual.searchParams.delete('categoria'); } else { atual.searchParams.set('categoria', cat); }
            history.replaceState(null, '', atual.pathname + atual.search);
        }

        grupo.addEventListener('click', function (e) {
            var b = e.target.closest('button[data-cat]');
            if (b) { aplicar(b.dataset.cat); }
        });

        aplicar(new URL(location.href).searchParams.get('categoria') || 'todos');
    })();
</script>
@endsection
