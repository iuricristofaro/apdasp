@extends('web.layouts.app')

@section('content')
<style>
    .tabela-class { width: 100%; border-collapse: collapse; background: #fff; }
    .tabela-class thead th { background: #1557a8; color: #fff; padding: .9rem .5rem; text-align: center; font-weight: 700; }
    .tabela-class thead th.time, .tabela-class td.time { text-align: left; }
    .tabela-class td { padding: .9rem .5rem; text-align: center; border-bottom: 1px solid #d9dee8; }
    .tabela-class tbody tr:nth-child(even) { background: #eef2f9; }
    .tabela-class td.pontos { font-weight: 700; }
    .tabela-class tr.destaque, .tabela-class tr.destaque:nth-child(even) { background: #fff7b8; font-weight: 700; }
    .tabela-wrap { border: 1px solid #d9dee8; border-radius: 8px; overflow-x: auto; }
    .tabela-legenda { color: #55607a; font-size: .85rem; margin-top: 1rem; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Futebol › Tabela de classificação</nav>
    <h1>Tabela de classificação</h1>
    <p>Posição da APDASP no campeonato.</p>
</section>

<section class="container py-5">
    @if ($campeonato && $times->isNotEmpty())
        <p>Campeonato: <strong>{{ $campeonato->nome }} · temporada {{ $campeonato->temporada }}</strong></p>

        <div class="tabela-wrap">
            <table class="tabela-class">
                <thead>
                    <tr>
                        <th scope="col">Pos</th>
                        <th scope="col" class="time">Time</th>
                        <th scope="col" title="Pontos">P</th>
                        <th scope="col" title="Jogos">J</th>
                        <th scope="col" title="Vitórias">V</th>
                        <th scope="col" title="Empates">E</th>
                        <th scope="col" title="Derrotas">D</th>
                        <th scope="col" title="Gols pró">GP</th>
                        <th scope="col" title="Gols contra">GC</th>
                        <th scope="col" title="Saldo de gols">SG</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($times as $time)
                        <tr @class(['destaque' => $time->destaque])>
                            <td>{{ $loop->iteration }}°</td>
                            <td class="time">{{ $time->nome }}</td>
                            <td class="pontos">{{ $time->pontos }}</td>
                            <td>{{ $time->jogos }}</td>
                            <td>{{ $time->vitorias }}</td>
                            <td>{{ $time->empates }}</td>
                            <td>{{ $time->derrotas }}</td>
                            <td>{{ $time->gols_pro }}</td>
                            <td>{{ $time->gols_contra }}</td>
                            <td>{{ $time->saldo }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="tabela-legenda">
            P = pontos · J = jogos · V = vitórias · E = empates · D = derrotas · GP = gols pró · GC = gols contra · SG = saldo de gols.
            Atualizada em {{ $campeonato->updated_at->format('d/m/Y') }}.
        </p>
    @else
        <p class="text-muted">A tabela de classificação será publicada em breve.</p>
    @endif
</section>
@endsection
