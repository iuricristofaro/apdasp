@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Social<span>›</span>Cultura e lazer</div>
        <h1>Cultura e lazer</h1>
        <p>Encontros, passeios, festas e atividades culturais da comunidade.</p>
    </div>
</header>

<section class="secao">
    <div class="container">

        {{-- Cartões fixos --}}
        <div class="grade-3">
            <div class="caixa"><h3>Cultura</h3><p>Teatro, oficinas, rodas de conversa e atividades em Libras.</p></div>
            <div class="caixa amarela"><h3>Lazer</h3><p>Passeios, festas e confraternizações para sócios e famílias.</p></div>
            <div class="caixa"><h3>Recreação</h3><p>Jogos e atividades para todas as idades.</p></div>
        </div>

        {{-- Próximas atividades --}}
        <div class="secao-cabeca">
            <h2>Próximas atividades</h2>
            @if ($todas)
                <a href="{{ route('cultura-e-lazer') }}">Ver menos</a>
            @else
                <a href="{{ route('cultura-e-lazer', ['todas' => 1]) }}">Calendário completo</a>
            @endif
        </div>

        @forelse ($atividades as $atividade)
            @if ($loop->first) <ul class="eventos"> @endif
            <li class="evento {{ mb_strtolower($atividade->categoria) === 'lazer' ? 'jogo' : '' }}">
                <div class="evento-data">
                    <b>{{ $atividade->dia }}</b><small>{{ $atividade->mes_abrev }}</small>
                </div>
                <div>
                    <h3>{{ $atividade->titulo }}</h3>
                    @if ($atividade->detalhe)
                        <p>{{ $atividade->detalhe }}</p>
                    @endif
                </div>
                <span class="etiqueta">{{ $atividade->categoria }}</span>
            </li>
            @if ($loop->last) </ul> @endif
        @empty
            <p class="legenda">Nenhuma atividade programada no momento.</p>
        @endforelse

    </div>
</section>
@endsection