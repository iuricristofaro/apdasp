@extends('web.layouts.app')

@section('content')
<section class="pagina-topo">
    <div class="container">
        <nav class="migalhas" aria-label="Você está em">
            <a href="{{ url('/') }}">Home</a> › <span>Social</span> › <span aria-current="page">Cultura e lazer</span>
        </nav>
        <h1>Cultura e lazer</h1>
        <p>Encontros, passeios, festas e atividades culturais da comunidade.</p>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="grade-3">
            <article class="caixa">
                <h3>Cultura</h3>
                <p>Teatro, oficinas, rodas de conversa e atividades em Libras.</p>
            </article>
            <article class="caixa amarela">
                <h3>Lazer</h3>
                <p>Passeios, festas e confraternizações para sócios e famílias.</p>
            </article>
            <article class="caixa">
                <h3>Recreação</h3>
                <p>Jogos e atividades para todas as idades.</p>
            </article>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="secao-cabeca">
            <h2>Próximas atividades</h2>
            @if (Route::has('cultura-e-lazer'))
                <a href="{{ route('cultura-e-lazer') }}">Calendário completo</a>
            @endif
        </div>

        @if ($atividades->isEmpty())
            <p>Nenhuma atividade marcada por enquanto. Volte em breve.</p>
        @else
            <ul class="eventos">
                @foreach ($atividades as $a)
                    <li class="evento {{ $a->categoria === 'lazer' ? 'jogo' : '' }}">
                        <div class="evento-data"><strong>{{ $a->dia }}</strong><span>{{ $a->mes }}</span></div>
                        <div>
                            <h3>{{ $a->titulo }}</h3>
                            <p>{{ $a->detalhe }}</p>
                        </div>
                        <span class="etiqueta">{{ $a->categoria_nome }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
@endsection
