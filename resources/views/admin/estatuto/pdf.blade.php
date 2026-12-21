@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">PDF do estatuto</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header">Arquivo atual</div>
        <div class="card-body">
            @if ($documento)
                <p class="mb-2">
                    <i class="bi bi-file-earmark-pdf text-danger"></i>
                    <strong>{{ $documento->nome_original }}</strong>
                    <span class="text-muted">· enviado em {{ $documento->updated_at->format('d/m/Y H:i') }}</span>
                </p>
                <a href="{{ $documento->url }}" target="_blank" class="btn btn-sm btn-outline-secondary">Abrir PDF</a>
                <form action="{{ route('admin.estatuto.pdf.destroy') }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Remover o PDF do estatuto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Remover</button>
                </form>
            @else
                <p class="text-muted mb-0">Nenhum PDF enviado.</p>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.estatuto.pdf.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card mb-3">
            <div class="card-header">{{ $documento ? 'Substituir PDF' : 'Enviar PDF' }}</div>
            <div class="card-body">
                <input type="file" name="arquivo" accept="application/pdf"
                       class="form-control @error('arquivo') is-invalid @enderror">
                @error('arquivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Somente PDF, até 10 MB.</div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
        <a href="{{ route('admin.estatuto.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection