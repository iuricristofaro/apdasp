@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › Diretoria</nav>
    <h1>Diretoria</h1>
    <p>Quem conduz a associação no mandato atual.</p>
</section>

<section class="container">
    @if ($mandato)
        <p>Mandato: <strong>{{ $mandato }}</strong></p>
    @endif

    <div class="diretoria-grid">
        @forelse ($membros as $membro)
            <article class="diretoria-card">
                @if ($membro->foto_url)
                    <img src="{{ $membro->foto_url }}" alt="{{ $membro->nome }}" class="avatar">
                @else
                    <div class="avatar">{{ $membro->inicial }}</div>
                @endif
                <h3>{{ $membro->nome }}</h3>
                <p>{{ $membro->cargo }}</p>
            </article>
        @empty
            <p>Diretoria em atualização.</p>
        @endforelse
    </div>
</section>
@endsection