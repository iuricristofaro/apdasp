@extends('web.layouts.app')

@section('content')

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Futebol<span>›</span>Tabela de classificação</div>
        <h1>Tabela de classificação</h1>
        <p>Posição da APDASP no campeonato.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
        @if ($campeonato && $times->isNotEmpty())
            <p>Campeonato: <b>{{ $campeonato->nome }} · temporada {{ $campeonato->temporada }}</b></p>
            <div class="tabela-rolagem">
                <table class="tabela" style="min-width:620px">
                <thead><tr><th class="num">Pos</th><th>Time</th><th class="num">P</th><th class="num">J</th><th class="num">V</th><th class="num">E</th><th class="num">D</th><th class="num">GP</th><th class="num">GC</th><th class="num">SG</th></tr></thead>
                <tbody>
                    @foreach ($times as $time)
                    <tr @class(['apdasp' => $time->destaque])>
                        <td class="num">{{ $loop->iteration }}º</td>
                        <td>{{ $time->nome }}</td>
                        <td class="num"><b>{{ $time->pontos }}</b></td>
                        <td class="num">{{ $time->jogos }}</td>
                        <td class="num">{{ $time->vitorias }}</td>
                        <td class="num">{{ $time->empates }}</td>
                        <td class="num">{{ $time->derrotas }}</td>
                        <td class="num">{{ $time->gols_pro }}</td>
                        <td class="num">{{ $time->gols_contra }}</td>
                        <td class="num">{{ $time->saldo }}</td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
            <p class="legenda">
            P = pontos · J = jogos · V = vitórias · E = empates · D = derrotas · GP = gols pró · GC = gols contra · SG = saldo de gols.
            Atualizada em {{ $campeonato->updated_at->format('d/m/Y') }}.
            </p>
            @else
                <p class="legenda">A tabela de classificação será publicada em breve.</p>
        @endif
    </div>
</section>
@endsection
