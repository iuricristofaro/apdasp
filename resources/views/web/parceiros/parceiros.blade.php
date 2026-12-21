@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Social › Parceiros</nav>
    <h1>Parceiros</h1>
    <p>Empresas e instituições que apoiam o trabalho da APDASP.</p>
</section>

<section class="container py-5">
    <div class="parceiros-grid">
        @forelse ($parceiros as $parceiro)
            @php $conteudo = $parceiro->logo_url
                ? '<img src="' . e($parceiro->logo_url) . '" alt="' . e($parceiro->nome) . '">'
                : '<span>' . e($parceiro->nome) . '</span>'; @endphp

            @if ($parceiro->site)
                <a href="{{ $parceiro->site }}" class="parceiro-card" target="_blank" rel="noopener"
                   title="{{ $parceiro->nome }}">{!! $conteudo !!}</a>
            @else
                <div class="parceiro-card" title="{{ $parceiro->nome }}">{!! $conteudo !!}</div>
            @endif
        @empty
            <p>Parceiros em atualização.</p>
        @endforelse
    </div>

    <div class="cta">
        <h3>Sua empresa pode apoiar a APDASP</h3>
        <a href="{{ url('/contato') }}" class="btn">Seja um parceiro</a>
    </div>
</section>
@endsection