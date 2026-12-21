@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Social › Cultura e lazer</nav>
    <h1>Cultura e lazer</h1>
    <p>Encontros, passeios, festas e atividades culturais da comunidade.</p>
</section>

<section class="container py-5">

    {{-- Cartões fixos --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <article class="card-info card-azul">
                <h3>Cultura</h3>
                <p>Teatro, oficinas, rodas de conversa e atividades em Libras.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info card-amarelo">
                <h3>Lazer</h3>
                <p>Passeios, festas e confraternizações para sócios e famílias.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info card-azul">
                <h3>Recreação</h3>
                <p>Jogos e atividades para todas as idades.</p>
            </article>
        </div>
    </div>

    {{-- Próximas atividades --}}
    <div class="secao-titulo d-flex justify-content-between align-items-end">
        <h2 class="mb-0">Próximas atividades</h2>
        @if ($todas)
            <a href="{{ route('cultura') }}">Ver menos</a>
        @else
            <a href="{{ route('cultura', ['todas' => 1]) }}">Calendário completo</a>
        @endif
    </div>

    <div class="atividades mt-3">
        @forelse ($atividades as $atividade)
            <article class="atividade {{ $atividade->cor_classe }}">
                <div class="atividade-data">
                    <strong>{{ $atividade->dia }}</strong>
                    <span>{{ $atividade->mes_abrev }}</span>
                </div>
                <div class="atividade-info">
                    <h3>{{ $atividade->titulo }}</h3>
                    @if ($atividade->detalhe)
                        <p>{{ $atividade->detalhe }}</p>
                    @endif
                </div>
                <span class="atividade-tag">{{ $atividade->categoria }}</span>
            </article>
        @empty
            <p>Nenhuma atividade programada no momento.</p>
        @endforelse
    </div>
</section>
@endsection