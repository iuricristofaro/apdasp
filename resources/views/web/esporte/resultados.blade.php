@extends('web.layouts.app')

@section('content')
<style>
    .paginacao { display: flex; flex-wrap: wrap; justify-content: center; gap: .4rem; margin: 2rem 0 .6rem; }
    .paginacao a, .paginacao span { min-width: 2.6rem; padding: .5rem .9rem; text-align: center; border: 1px solid #1557a8;
                                     border-radius: 999px; font-weight: 700; text-decoration: none; color: #1557a8; background: #fff; }
    .paginacao a:hover, .paginacao a:focus-visible { background: #1557a8; color: #fff; }
    .paginacao .ativo { background: #0b2f63; border-color: #0b2f63; color: #fff; }
    .paginacao .desativado { border-color: #cbd5e1; color: #94a3b8; }
    .paginacao-info { text-align: center; color: #4a5568; font-size: .9rem; margin: 0 0 2rem; }
</style>

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Esporte<span>›</span>Resultados</div>
        <h1>Resultados</h1>
        <p>Placares e classificação das competições.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($resultados->isEmpty())
            <p>Os resultados aparecem aqui depois dos jogos.</p>
        @else
            <div class="tabela-rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Competição</th>
                            <th>Mandante</th>
                            <th>Placar</th>
                            <th>Visitante</th>
                            <th>Resultado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resultados as $r)
                            <tr>
                                <td>{{ $r->data->format('d/m') }}</td>
                                <td>{{ $r->competicao }}</td>
                                <td>{{ $r->mandante }}</td>
                                <td class="placar-grande">{{ $r->placar }}</td>
                                <td>{{ $r->visitante }}</td>
                                <td>{{ $r->resultado }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($resultados->hasPages())
                {{ $resultados->links('vendor.pagination.apdasp', ['item' => 'resultados']) }}
            @endif
        @endif
    </div>
</section>
@endsection
