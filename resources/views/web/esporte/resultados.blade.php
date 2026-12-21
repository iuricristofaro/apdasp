@extends('web.layouts.app')
@section('titulo', 'Resultados – Esporte – APDASP')

@section('content')
  @include('web.partials.topo-pagina', ['secao' => 'Esporte', 'titulo' => 'Resultados', 'lead' => 'Placares e classificação das competições.'])
  <section class="secao">
    <div class="container">
      @if ($itens->isEmpty())
        <p>Nenhum resultado cadastrado.</p>
      @else
        <div class="tabela-rolagem">
          <table class="tabela">
            <thead>
              <tr><th>Data</th><th>Competição</th><th>Mandante</th><th>Placar</th><th>Visitante</th><th>Resultado</th></tr>
            </thead>
            <tbody>
              @foreach ($itens as $r)
                <tr>
                  <td>{{ $r->data?->format('d/m') }}</td>
                  <td>{{ $r->titulo }}</td>
                  <td>{{ $r->mandante }}</td>
                  <td class="placar-grande">{{ $r->placar }}</td>
                  <td>{{ $r->visitante }}</td>
                  <td>{{ \App\Models\AdminHome::RESULTADOS[$r->resultado] ?? '' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </section>
@endsection
