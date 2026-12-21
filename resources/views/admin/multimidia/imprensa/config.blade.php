@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Contato e kit de imprensa</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.multimidia.imprensa.config.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-header">Contato de imprensa</div>
            <div class="card-body row g-3">
                <div class="col-12">
                    <label class="form-label">Nome do responsável</label>
                    <input type="text" name="responsavel" class="form-control @error('responsavel') is-invalid @enderror"
                           value="{{ old('responsavel', $config->responsavel) }}">
                    @error('responsavel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $config->email) }}" placeholder="imprensa@apdasp.org.br">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">WhatsApp (mensagem)</label>
                    <input type="tel" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                           value="{{ old('whatsapp', $config->whatsapp_formatado) }}" placeholder="(11) 90000-0000">
                    @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Kit de imprensa</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Logotipo</label>
                    <input type="file" name="logotipo" accept=".png,.jpg,.jpeg,.webp,.zip"
                           class="form-control @error('logotipo') is-invalid @enderror">
                    @error('logotipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">PNG, JPG, WebP ou ZIP (vários formatos juntos), até 10 MB.</div>
                    @if ($config->logotipo_url)
                        <div class="mt-2">
                            <a href="{{ $config->logotipo_url }}" target="_blank">Arquivo atual</a>
                            <div class="form-check">
                                <input type="checkbox" name="remover_logotipo" value="1" class="form-check-input" id="remover_logotipo">
                                <label class="form-check-label" for="remover_logotipo">Remover</label>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Apresentação institucional (PDF)</label>
                    <input type="file" name="apresentacao" accept="application/pdf"
                           class="form-control @error('apresentacao') is-invalid @enderror">
                    @error('apresentacao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Somente PDF, até 10 MB.</div>
                    @if ($config->apresentacao_url)
                        <div class="mt-2">
                            <a href="{{ $config->apresentacao_url }}" target="_blank">Arquivo atual</a>
                            <div class="form-check">
                                <input type="checkbox" name="remover_apresentacao" value="1" class="form-check-input" id="remover_apresentacao">
                                <label class="form-check-label" for="remover_apresentacao">Remover</label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.multimidia.imprensa.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
