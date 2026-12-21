@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › Estatuto</nav>
    <h1>Estatuto</h1>
    <p>As regras que organizam a vida da associação.</p>
</section>

<section class="container">
    @if ($documento)
        <a href="{{ $documento->url }}" class="btn btn-primary mb-4" target="_blank" download>
            Baixar estatuto (PDF)
        </a>
    @endif

    <div class="accordion" id="estatutoAcordeao">
        @forelse ($capitulos as $capitulo)
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#cap-{{ $capitulo->id }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $capitulo->titulo }}
                    </button>
                </h2>
                <div id="cap-{{ $capitulo->id }}"
                     class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                     data-bs-parent="#estatutoAcordeao">
                    <div class="accordion-body">{!! nl2br(e($capitulo->texto)) !!}</div>
                </div>
            </div>
        @empty
            <p>Estatuto em atualização.</p>
        @endforelse
    </div>
</section>
@endsection