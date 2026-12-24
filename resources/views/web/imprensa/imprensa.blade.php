@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
    <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Multimídia<span>›</span>Imprensa</div>
    <h1>Imprensa</h1>
    <p>A APDASP na mídia e materiais para jornalistas.</p>
    </div>
</header>
<section class="secao">
    <div class="container">
    <h2>Na mídia</h2>
    <ul class="lista-imprensa">
        @forelse ($materias as $materia)
            <li>
                <div>
                    <span class="data">{{ $materia->data->format('d/m/Y') }}</span><br>
                    <span class="veiculo">{{ $materia->veiculo }}</span>
                </div>
            <div>
                @if ($materia->url)
                    <a href="{{ $materia->url }}" target="_blank" rel="noopener">{{ $materia->titulo }}</a>
                @else
                    {{ $materia->titulo }}
                @endif
            </div></li>
        @empty
            <li>
                <p>
                    <div>Nenhuma matéria publicada por enquanto.</div>
                </p>
            </li>
        @endforelse
    </ul>
    <div class="grade-3">
        <div class="caixa">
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
        </div>
        <div class="caixa amarela">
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
        </div>
    </div>

    </div>
</section>
@endsection
