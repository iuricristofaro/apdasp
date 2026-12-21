@extends('web.layouts.app')
@section('titulo', 'Atletas – Esporte – APDASP')

@section('content')
  @include('web.partials.topo-pagina', ['secao' => 'Esporte', 'titulo' => 'Atletas', 'lead' => 'Conheça quem representa a APDASP nas competições.'])
  <section class="secao">
    <div class="container">
      @if ($itens->isEmpty())
        <p>Nenhum atleta cadastrado.</p>
      @else
        <div class="diretoria">
          @foreach ($itens as $a)
            <article class="membro">
              <div class="foto">
                @if ($a->imagem)<img src="{{ url("storage/{$a->imagem}") }}" alt="{{ $a->titulo }}">@else{{ mb_strtoupper(mb_substr($a->titulo, 0, 1)) }}@endif
              </div>
              <h3>{{ $a->titulo }}</h3>
              <p>{{ $a->descricao }}</p>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
