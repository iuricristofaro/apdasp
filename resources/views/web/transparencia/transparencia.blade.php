@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>Transparência</div>
        <h1>Transparência</h1>
        <p>Documentos e prestação de contas para consulta dos associados e da sociedade.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="tabela-rolagem">
            <table class="tabela">
                <thead>
                    <tr><th>Documento</th><th>Ano</th><th>Arquivo</th></tr>
                </thead>
                <tbody>
                    @forelse ($documentos as $documento)
                        <tr>
                            <td>{{ $documento->titulo }}</td>
                            <td>{{ $documento->ano }}</td>
                            <td>
                                <a class="baixar" href="{{ $documento->url }}" target="_blank" rel="noopener" download>Baixar PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Documentos em atualização.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection