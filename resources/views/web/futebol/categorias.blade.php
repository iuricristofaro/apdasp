@extends('web.layouts.app')

@section('content')
<style>
    .cat-grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.1rem; }
    .cat-card { background: #fff; border: 1px solid #d9dee8; border-top: 6px solid #1557a8; border-radius: 8px; padding: 1.3rem 1.4rem; }
    .cat-card.amarelo { border-top-color: #e6c800; }
    .cat-card h2 { font-size: 1.2rem; font-weight: 800; color: #1557a8; margin: 0 0 .7rem; }
    .cat-card p { margin: 0 0 .6rem; line-height: 1.6; }
    .cat-card .treinos { font-size: .85rem; color: #0b1f3f; margin: 0; }
    .cta-faixa {
        display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        background: #1557a8; color: #fff; border-radius: 8px; padding: 1.6rem 1.6rem; margin-top: 2rem;
    }
    .cta-faixa h2 { margin: 0; font-size: 1.5rem; font-weight: 800; color: #fff; }
    .cta-faixa a {
        background: #ffe600; color: #0b2f63; font-weight: 800; text-decoration: none;
        padding: .8rem 1.6rem; border-radius: 6px;
    }
    .cta-faixa a:hover { background: #fff27a; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Futebol › Categorias</nav>
    <h1>Categorias</h1>
    <p>Equipes e faixas de idade do futebol da APDASP.</p>
</section>

<section class="container py-5">
    @if ($categorias->isNotEmpty())
        <div class="cat-grade">
            @foreach ($categorias as $categoria)
                <article class="cat-card {{ $loop->even ? 'amarelo' : '' }}">
                    <h2>{{ $categoria->nome }}</h2>
                    @if ($categoria->descricao)
                        <p>{{ $categoria->descricao }}</p>
                    @endif
                    @if ($categoria->treinos)
                        <p class="treinos">Treinos: {{ $categoria->treinos }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <p class="text-muted">As categorias serão publicadas em breve.</p>
    @endif

    <div class="cta-faixa">
        <h2>Quer jogar na APDASP?</h2>
        <a href="{{ \Illuminate\Support\Facades\Route::has('associe-se') ? route('associe-se') : url('/associe-se') }}">Associe-se</a>
    </div>
</section>
@endsection
