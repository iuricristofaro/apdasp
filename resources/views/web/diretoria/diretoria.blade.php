@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>Diretoria</div>
        <h1>Diretoria</h1>
        <p>Quem conduz a associação no mandato atual.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @if ($mandato)
            <p>Mandato: <b>{{ $mandato }}</b></p>
        @endif

        @forelse ($membros as $membro)
            @if ($loop->first) <div class="diretoria"> @endif
            <article class="membro">
                <div class="foto">
                    @if ($membro->foto_url)
                        <img src="{{ $membro->foto_url }}" alt="{{ $membro->nome }}" loading="lazy">
                    @else
                        {{ $membro->inicial }}
                    @endif
                </div>
                <h3>{{ $membro->nome }}</h3>
                <p>{{ $membro->cargo }}</p>
            </article>
            @if ($loop->last) </div> @endif
        @empty
            <p class="legenda">Diretoria em atualização.</p>
        @endforelse
    </div>
</section>
@endsection