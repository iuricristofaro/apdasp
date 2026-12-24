@extends('web.layouts.app')

@section('content')
{{-- Usa as classes do styles.css do site (pagina-topo, migalhas, secao, secao-cabeca, eventos, evento, etiqueta, tabela...). Sem CSS próprio. --}}
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Futebol<span>›</span>Jogos e resultados</div>
        <h1>Jogos e resultados</h1>
        <p>Próximas partidas e placares das últimas rodadas.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="secao-cabeca"><h2>Próximos jogos</h2></div>

        @forelse ($proximos as $jogo)
            @if ($loop->first) <ul class="eventos" style="margin-bottom:2.5rem"> @endif
            <li class="evento {{ $jogo->em_casa ? 'jogo' : '' }}">
                <div class="evento-data" aria-label="{{ $jogo->data_jogo->format('d/m/Y') }}">
                    <b>{{ $jogo->dia }}</b><small>{{ $jogo->mes_abrev }}</small>
                </div>
                <div>
                    <h3>{{ $jogo->confronto }}</h3>
                    @if ($jogo->detalhe !== '' || $jogo->situacao === 'adiado')
                        <p>{{ $jogo->detalhe }}@if ($jogo->situacao === 'adiado')@if ($jogo->detalhe !== '') · @endif<strong>Adiado</strong>@endif</p>
                    @endif
                </div>
                <span class="etiqueta">{{ $jogo->competicao }}</span>
            </li>
            @if ($loop->last) </ul> @endif
        @empty
            <p class="legenda" style="margin-bottom:2.5rem">Nenhum jogo marcado por enquanto.</p>
        @endforelse

        <div class="secao-cabeca"><h2>Últimos resultados</h2></div>

        @if ($resultados->count())
            <div class="tabela-rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Competição</th>
                            <th>Mandante</th>
                            <th>Placar</th>
                            <th>Visitante</th>
                            <th class="num" title="Vitória, empate ou derrota da APDASP">V/E/D</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resultados as $jogo)
                            <tr>
                                <td>{{ $jogo->data_jogo->format('d/m') }}</td>
                                <td>{{ $jogo->competicao }}</td>
                                <td>{{ $jogo->mandante }}</td>
                                <td class="placar-grande">{{ $jogo->placar }}</td>
                                <td>{{ $jogo->visitante }}</td>
                                <td class="num">{{ $jogo->resultado }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="legenda">V = vitória · E = empate · D = derrota.</p>

            @if ($todos)
                <div class="legenda">{{ $resultados->links() }}</div>
                <p><a href="{{ route('jogos') }}">Ver só os últimos resultados</a></p>
            @elseif ($temMais)
                <p><a href="{{ route('jogos', ['todos' => 1]) }}">Ver todos os resultados</a></p>
            @endif
        @else
            <p class="legenda">Os resultados aparecem aqui depois dos jogos.</p>
        @endif
    </div>
</section>
@endsection
