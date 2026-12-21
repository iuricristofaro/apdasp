@extends('web.layouts.app')
@section('titulo', 'Modalidades – Esporte – APDASP')

@section('content')
  @include('web.partials.topo-pagina', ['secao' => 'Esporte', 'titulo' => 'Modalidades', 'lead' => 'Esportes praticados na APDASP, com horários e locais de treino.'])
  <section class="secao">
    <div class="container">
      @if ($itens->isEmpty())
        <p>Nenhuma modalidade cadastrada.</p>
      @else
        <div class="grade-3">
          @foreach ($itens as $m)
            <article class="caixa {{ $loop->even ? 'amarela' : '' }}">
              <h3>{{ $m->titulo }}</h3>
              @if ($m->descricao)<p>{{ $m->descricao }}</p>@endif
              @if ($m->hora || $m->local)
                <p><small>Treinos: {{ $m->hora }}@if ($m->local) · {{ $m->local }}@endif</small></p>
              @endif
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
