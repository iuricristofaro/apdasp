@extends('web.layouts.app')

@section('content')
<style>
    .atleta-grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.1rem; }
    .atleta-card { background: #fff; border: 1px solid #d9dee8; border-radius: 8px; padding: 1.4rem 1rem; text-align: center; }
    .atleta-foto { width: 96px; height: 96px; box-sizing: border-box; margin: 0 auto .9rem; border-radius: 50%; overflow: hidden;
                   background: #1557a8; border: 4px solid #ffe600; color: #fff; font-size: 2.2rem; font-weight: 800;
                   display: flex; align-items: center; justify-content: center; }
    .atleta-foto img { display: block; width: 100%; height: 100%; max-width: none; object-fit: cover; object-position: center 20%; }
    .atleta-nome { font-weight: 700; margin: 0; color: #0b1f3f; }
    .atleta-modalidade { margin: .15rem 0 0; font-size: .9rem; color: #55607a; }
</style>

<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Esporte<span>›</span>Atletas</div>
        <h1>Atletas</h1>
        <p>Conheça quem representa a APDASP nas competições.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($atletas->isEmpty())
            <p>Os atletas serão apresentados em breve.</p>
        @else
            <div class="atleta-grade">
                @foreach ($atletas as $atleta)
                    <article class="atleta-card">
                        <div class="atleta-foto">
                            @if ($atleta->mini_url)
                                <img src="{{ $atleta->mini_url }}" alt="Foto de {{ $atleta->nome }}" loading="lazy">
                            @else
                                <span aria-hidden="true">{{ $atleta->inicial }}</span>
                            @endif
                        </div>
                        <p class="atleta-nome">{{ $atleta->nome }}</p>
                        @if ($atleta->modalidade)
                            <p class="atleta-modalidade">{{ $atleta->modalidade->nome }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
