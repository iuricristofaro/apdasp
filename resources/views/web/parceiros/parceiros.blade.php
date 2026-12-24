@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Social<span>›</span>Parceiros</div>
        <h1>Parceiros</h1>
        <p>Empresas e instituições que apoiam o trabalho da APDASP.</p>
    </div>
</header>

<section class="secao">
    <div class="container">

        @forelse ($parceiros as $parceiro)
            @if ($loop->first) <div class="logos"> @endif

            @if ($parceiro->site)
                <a href="{{ $parceiro->site }}" target="_blank" rel="noopener" title="{{ $parceiro->nome }}">
            @else
                <a title="{{ $parceiro->nome }}">
            @endif
                @if ($parceiro->logo_url)
                    <img src="{{ $parceiro->logo_url }}" alt="{{ $parceiro->nome }}">
                @else
                    <span>{{ $parceiro->nome }}</span>
                @endif
            </a>

            @if ($loop->last) </div> @endif
        @empty
            <p class="legenda">Parceiros em atualização.</p>
        @endforelse

        <div class="chamada">
            <h2>Sua empresa pode apoiar a APDASP</h2>
            <a class="botao" href="{{ \Illuminate\Support\Facades\Route::has('contato') ? route('contato') : url('/contato') }}">Seja um parceiro</a>
        </div>

    </div>
</section>
@endsection