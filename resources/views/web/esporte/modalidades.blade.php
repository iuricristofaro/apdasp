@extends('web.layouts.app')

@section('content')
<style>
    .modalidades-grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.2rem; }
    .modalidades-grade .caixa h3 { margin-top: 0; }
    .modalidades-grade .treinos { font-size: .9rem; margin: .5rem 0 0; }
</style>

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Esporte<span>›</span>Modalidades</div>
        <h1>Modalidades</h1>
        <p>Esportes praticados na APDASP, com horários e locais de treino.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($modalidades->isEmpty())
            <p>As modalidades serão divulgadas em breve.</p>
        @else
            <div class="modalidades-grade">
                @foreach ($modalidades as $modalidade)
                    <article class="caixa {{ $loop->even ? 'amarela' : '' }}">
                        <h3>{{ $modalidade->nome }}</h3>
                        @if ($modalidade->descricao)
                            <p>{{ $modalidade->descricao }}</p>
                        @endif
                        @if ($modalidade->treinos !== '')
                            <p class="treinos">{{ $modalidade->treinos }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
