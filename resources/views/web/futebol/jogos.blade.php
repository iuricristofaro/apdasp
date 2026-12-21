@extends('web.layouts.app')

@section('content')
<style>
    .jogos-titulo { color: #0b2f63; font-weight: 800; margin: 2.2rem 0 1.2rem; padding-bottom: .6rem; border-bottom: 4px solid #ffe600; }
    .jogos-titulo:first-child { margin-top: 0; }
    .proximo {
        display: flex; align-items: center; gap: 1rem; background: #fff; border: 1px solid #d9dee8;
        border-left: 6px solid #1557a8; border-radius: 8px; padding: .9rem 1.1rem; margin-bottom: .8rem;
    }
    .proximo.casa { border-left-color: #ffe600; }
    .proximo .data {
        flex: none; width: 83px; background: #1557a8; color: #fff; border-radius: 6px; text-align: center; padding: .55rem 0;
    }
    .proximo .data .dia { display: block; font-size: 1.7rem; font-weight: 800; line-height: 1; }
    .proximo .data .mes { display: block; font-size: .85rem; font-weight: 700; margin-top: .2rem; }
    .proximo .info { flex: 1; min-width: 0; }
    .proximo .info h3 { font-size: 1.15rem; font-weight: 800; margin: 0 0 .2rem; color: #0b1f3f; }
    .proximo .info p { margin: 0; color: #55607a; font-size: .95rem; }
    .pilula { flex: none; background: #eef2f9; color: #0b2f63; font-weight: 700; font-size: .85rem; padding: .35rem .8rem; border-radius: 999px; }
    .pilula.adiado { background: #fff3cd; color: #7a5b00; }
    .resultados-wrap { border: 1px solid #d9dee8; border-radius: 8px; overflow-x: auto; }
    .resultados { width: 100%; border-collapse: collapse; background: #fff; }
    .resultados thead th { background: #1557a8; color: #fff; text-align: left; padding: .9rem 1rem; white-space: nowrap; }
    .resultados td { padding: .85rem 1rem; border-bottom: 1px solid #d9dee8; }
    .resultados tbody tr:nth-child(even) { background: #eef2f9; }
    .resultados .placar { font-weight: 800; font-size: 1.1rem; white-space: nowrap; }
    .resultados .ved { text-align: center; }
    .resultados thead th.ved { text-align: center; }
    @media (max-width: 560px) { .proximo { flex-wrap: wrap; } }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Futebol › Jogos e resultados</nav>
    <h1>Jogos e resultados</h1>
    <p>Próximas partidas e placares das últimas rodadas.</p>
</section>

<section class="container py-5">

    <h2 class="jogos-titulo">Próximos jogos</h2>
    @forelse ($proximos as $jogo)
        <article class="proximo {{ $jogo->em_casa ? 'casa' : 'fora' }}">
            <div class="data" aria-label="{{ $jogo->data_jogo->format('d/m/Y') }}">
                <span class="dia">{{ $jogo->dia }}</span>
                <span class="mes">{{ $jogo->mes_abrev }}</span>
            </div>
            <div class="info">
                <h3>{{ $jogo->confronto }}</h3>
                @if ($jogo->detalhe !== '')
                    <p>{{ $jogo->detalhe }}</p>
                @endif
            </div>
            @if ($jogo->situacao === 'adiado')
                <span class="pilula adiado">Adiado</span>
            @endif
            <span class="pilula">{{ $jogo->competicao }}</span>
        </article>
    @empty
        <p class="text-muted">Nenhum jogo marcado por enquanto.</p>
    @endforelse

    <h2 class="jogos-titulo">Últimos resultados</h2>
    @if ($resultados->count())
        <div class="resultados-wrap">
            <table class="resultados">
                <thead>
                    <tr>
                        <th scope="col">Data</th>
                        <th scope="col">Competição</th>
                        <th scope="col">Mandante</th>
                        <th scope="col">Placar</th>
                        <th scope="col">Visitante</th>
                        <th scope="col" class="ved" title="Vitória, empate ou derrota da APDASP">V/E/D</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($resultados as $jogo)
                        <tr>
                            <td>{{ $jogo->data_jogo->format('d/m') }}</td>
                            <td>{{ $jogo->competicao }}</td>
                            <td>{{ $jogo->mandante }}</td>
                            <td class="placar">{{ $jogo->placar }}</td>
                            <td>{{ $jogo->visitante }}</td>
                            <td class="ved">{{ $jogo->resultado }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($todos)
            <div class="mt-3">{{ $resultados->links() }}</div>
            <p class="mt-3"><a href="{{ route('jogos') }}">Ver só os últimos resultados</a></p>
        @elseif ($temMais)
            <p class="mt-3"><a href="{{ route('jogos', ['todos' => 1]) }}">Ver todos os resultados</a></p>
        @endif
    @else
        <p class="text-muted">Os resultados aparecem aqui depois dos jogos.</p>
    @endif
</section>
@endsection
