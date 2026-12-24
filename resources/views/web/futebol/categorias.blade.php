@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Futebol<span>›</span>Categorias</div>
        <h1>Categorias</h1>
        <p>Equipes e faixas de idade do futebol da APDASP.</p>
    </div>
</header>"
<section class="secao">
    <div class="container">
        <p>Categorias de exemplo: mantenha só as que existem na associação.</p>
        @if ($categorias->isNotEmpty())
        <div class="grade-3">
             @foreach ($categorias as $categoria)
                <article class="caixa {{ $loop->even ? 'amarelo' : '' }}">
                    <h3>{{ $categoria->nome }}</h3>
                    @if ($categoria->descricao)
                    <p>{{ $categoria->descricao }}</p>
                    @endif
                    @if ($categoria->treinos)
                    <p><small>Treinos: {{ $categoria->treinos }}</small></p>
                    @endif
                </article>
            @endforeach
        </div>
        @else
            <p class="text-muted">As categorias serão publicadas em breve.</p>
        @endif
        <div class="chamada">
            <h2>Quer jogar na APDASP?</h2>
            <a class="botao" href="{{ \Illuminate\Support\Facades\Route::has('associe-se') ? route('associe-se') : url('/associe-se') }}">Associe-se</a>
        </div>
    </div>
</section>
@endsection
