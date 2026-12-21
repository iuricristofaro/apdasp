@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Multimídia › Imprensa</nav>
    <h1>Imprensa</h1>
    <p>A APDASP na mídia e materiais para jornalistas.</p>
</section>

<section class="container py-5">

    {{-- Na mídia --}}
    <h2>Na mídia</h2>
    <ul class="imprensa-lista list-unstyled">
        @forelse ($materias as $materia)
            <li class="imprensa-item">
                <div class="imprensa-meta">
                    <time datetime="{{ $materia->data->format('Y-m-d') }}">{{ $materia->data->format('d/m/Y') }}</time>
                    <strong>{{ $materia->veiculo }}</strong>
                </div>
                <div class="imprensa-titulo">
                    @if ($materia->url)
                        <a href="{{ $materia->url }}" target="_blank" rel="noopener">{{ $materia->titulo }}</a>
                    @else
                        {{ $materia->titulo }}
                    @endif
                </div>
            </li>
        @empty
            <li>Nenhuma matéria publicada por enquanto.</li>
        @endforelse
    </ul>

    {{-- Contato e kit --}}
    <div class="row g-3 mt-4">
        <div class="col-md-6">
            <article class="card-info card-azul">
                <h3>Contato de imprensa</h3>
                @if ($config->responsavel) <p>{{ $config->responsavel }}</p> @endif
                @if ($config->email)
                    <p><a href="mailto:{{ $config->email }}">{{ $config->email }}</a></p>
                @endif
                @if ($config->whatsapp_link)
                    <p>WhatsApp (mensagem):
                        <a href="{{ $config->whatsapp_link }}" target="_blank" rel="noopener">{{ $config->whatsapp_formatado }}</a>
                    </p>
                @endif
                @if (! $config->responsavel && ! $config->email && ! $config->whatsapp_link)
                    <p>Contato em atualização.</p>
                @endif
            </article>
        </div>
        <div class="col-md-6">
            <article class="card-info card-amarelo">
                <h3>Kit de imprensa</h3>
                @if ($config->logotipo_url)
                    <p><a href="{{ $config->logotipo_url }}" download><strong>Baixar logotipo</strong></a></p>
                @endif
                @if ($config->apresentacao_url)
                    <p><a href="{{ $config->apresentacao_url }}" target="_blank" rel="noopener" download>
                        <strong>Apresentação institucional (PDF)</strong></a></p>
                @endif
                @if (! $config->logotipo_url && ! $config->apresentacao_url)
                    <p>Materiais em atualização.</p>
                @endif
            </article>
        </div>
    </div>
</section>
@endsection
