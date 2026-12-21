@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Dados da página Fale conosco</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.contato.dados.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-body row g-3">
                <div class="col-12">
                    <label class="form-label">Endereço <span class="text-muted">(Enter separa as linhas)</span></label>
                    <textarea name="endereco" rows="3" maxlength="300"
                              class="form-control @error('endereco') is-invalid @enderror"
                              placeholder="Rua, número – Bairro&#10;São Paulo – SP · CEP 00000-000">{{ old('endereco', $dados->endereco) }}</textarea>
                    @error('endereco') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">WhatsApp (somente mensagem)</label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                           value="{{ old('whatsapp', $dados->whatsapp_formatado) }}" placeholder="(11) 99999-9999">
                    @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $dados->email) }}" placeholder="contato@seudominio.com.br">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Atendimento na sede</label>
                    <input type="text" name="atendimento" maxlength="300" class="form-control @error('atendimento') is-invalid @enderror"
                           value="{{ old('atendimento', $dados->atendimento) }}" placeholder="Sábados, das 9h às 12h.">
                    @error('atendimento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Mapa <span class="text-muted">(link para incorporar do Google Maps)</span></label>
                    <input type="url" name="mapa_url" maxlength="600" class="form-control @error('mapa_url') is-invalid @enderror"
                           value="{{ old('mapa_url', $dados->mapa_url) }}" placeholder="https://www.google.com/maps/embed?pb=...">
                    <div class="form-text">
                        No Google Maps: procure o endereço &gt; Compartilhar &gt; Incorporar um mapa &gt; copie só o endereço que está
                        dentro de <code>src="..."</code>. Vazio = a página não mostra o mapa.
                    </div>
                    @error('mapa_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.contato.mensagens.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
