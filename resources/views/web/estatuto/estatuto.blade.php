@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>Estatuto</div>
        <h1>Estatuto</h1>
        <p>As regras que organizam a vida da associação.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($documento)
            <p>
                <a class="botao" href="{{ $documento->url }}" target="_blank" rel="noopener" download
                   style="background:var(--azul);border-color:var(--azul);color:#fff">Baixar estatuto (PDF)</a>
            </p>
        @endif

        @forelse ($capitulos as $capitulo)
            @if ($loop->first) <div class="sanfona"> @endif
            <details @if ($loop->first) open @endif>
                <summary>{{ $capitulo->titulo }}</summary>
                <div class="corpo"><p>{!! nl2br(e($capitulo->texto)) !!}</p></div>
            </details>
            @if ($loop->last) </div> @endif
        @empty
            <p class="legenda">Estatuto em atualização.</p>
        @endforelse
    </div>
</section>
@endsection