@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › Transparência</nav>
    <h1>Transparência</h1>
    <p>Documentos e prestação de contas para consulta dos associados e da sociedade.</p>
</section>

<section class="container">
    <div class="table-responsive">
        <table class="table table-striped align-middle tabela-transparencia">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Ano</th>
                    <th>Arquivo</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documentos as $documento)
                    <tr>
                        <td>{{ $documento->titulo }}</td>
                        <td>{{ $documento->ano }}</td>
                        <td>
                            <a href="{{ $documento->url }}" target="_blank" rel="noopener" download>
                                Baixar PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Documentos em atualização.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection