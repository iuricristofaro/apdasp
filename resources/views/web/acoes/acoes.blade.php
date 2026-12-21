@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Social › Ações sociais</nav>
    <h1>Ações sociais</h1>
    <p>Projetos que levam inclusão e apoio à comunidade surda.</p>
</section>

<section class="container py-5">
    <div class="acoes-grid">
        @forelse ($acoes as $acao)
            <article class="acao-card">
                <h3>{{ $acao->titulo }}</h3>
                @if ($acao->descricao)
                    <p>{!! nl2br(e($acao->descricao)) !!}</p>
                @endif
            </article>
        @empty
            <p>Ações em atualização.</p>
        @endforelse
    </div>

    <div class="cta">
        <h3>Quer ajudar?</h3>
        <a href="{{ route('voluntario') }}" class="btn">Seja voluntário</a>
    </div>
</section>
@endsection