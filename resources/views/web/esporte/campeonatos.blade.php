@extends('web.layouts.app')
@section('titulo', 'Campeonatos – Esporte – APDASP')

@section('content')
  @include('web.partials.topo-pagina', ['secao' => 'Esporte', 'titulo' => 'Campeonatos', 'lead' => 'Competições em andamento e próximas edições.'])
  <section class="secao">
    <div class="container">
      <div class="secao-cabeca"><h2>Próximos campeonatos</h2></div>
      @if ($itens->isEmpty())
        <p>Nenhum campeonato agendado no momento.</p>
      @else
        <ul class="eventos">
          @foreach ($itens as $c)
            <li class="evento {{ $loop->first ? 'jogo' : '' }}">
              <div class="evento-data"><b>{{ $c->dia }}</b><small>{{ $c->mes_abrev }}</small></div>
              <div>
                <h3>{{ $c->titulo }}</h3>
                <p>{{ collect([$c->hora, $c->local])->filter()->implode(' · ') }}</p>
              </div>
              @if ($c->descricao)<span class="etiqueta">{{ $c->descricao }}</span>@endif
            </li>
          @endforeach
        </ul>
      @endif
      <p style="margin-top:1.5rem">Resultados das rodadas na página <a href="{{ route('web.esporte.resultados') }}">Resultados</a>.</p>
    </div>
  </section>
@endsection
