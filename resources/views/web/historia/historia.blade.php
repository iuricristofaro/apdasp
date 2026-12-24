@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>Nossa história</div>
        <h1>Nossa história</h1>
        <p>Mais de 30 anos de esporte, cultura e união da comunidade surda.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        @forelse ($marcos as $marco)
            @if ($loop->first) <ol class="tempo"> @endif
            <li>
                <b>{{ $marco->ano }}</b>
                <p>{!! nl2br(e($marco->texto)) !!}</p>
            </li>
            @if ($loop->last) </ol> @endif
        @empty
            <p class="legenda">A linha do tempo será publicada em breve.</p>
        @endforelse

        <div class="chamada">
            <h2>Faça parte da APDASP</h2>
            <a class="botao" href="{{ \Illuminate\Support\Facades\Route::has('associe-se') ? route('associe-se') : url('/associe-se') }}">Associe-se</a>
        </div>
    </div>
</section>
@endsection