@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › Nossa história</nav>
    <h1>Nossa história</h1>
    <p>Mais de 30 anos de esporte, cultura e união da comunidade surda.</p>
</section>

<section class="container">
    <ul class="timeline">
        @foreach ($marcos as $marco)
            <li>
                <h2>{{ $marco->ano }}</h2>
                <p>{!! nl2br(e($marco->texto)) !!}</p>
            </li>
        @endforeach
    </ul>

    <div class="cta">
        <h3>Faça parte da APDASP</h3>
        <a href="{{ url('/associe-se') }}" class="btn">Associe-se</a>
    </div>
</section>
@endsection