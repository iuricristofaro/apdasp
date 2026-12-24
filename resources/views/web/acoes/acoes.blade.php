@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
    <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Social<span>›</span>Ações sociais</div>
    <h1>Ações sociais</h1>
    <p>Projetos que levam inclusão e apoio à comunidade surda.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
    <div class="grade-3">
         @forelse ($acoes as $acao)
        <article class="caixa">
            <h3>{{ $acao->titulo }}</h3>
            <p>{{ $acao->descricao }}</p>
        </article>
        @empty
        <p>Nenhuma ação social cadastrada.</p>
        @endforelse
    </div>
    <div class="chamada"><h2>Quer ajudar?</h2><a class="botao" href="{{ route('seja-voluntario') }}">Seja voluntário</a></div>

    </div>
</section>
@endsection