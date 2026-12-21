@if ($pedido->exists)
    <div class="alert alert-light border">
        Recebido em <strong>{{ $pedido->created_at->format('d/m/Y \à\s H:i') }}</strong>.
        @if ($pedido->whatsapp_link)
            <a href="{{ $pedido->whatsapp_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-success ms-2">
                <i class="bi bi-whatsapp"></i> Responder pelo WhatsApp
            </a>
        @endif
        @if ($pedido->email)
            <a href="mailto:{{ $pedido->email }}?subject={{ rawurlencode('APDASP: ' . $pedido->assunto) }}"
               class="btn btn-sm btn-outline-secondary ms-1">
                <i class="bi bi-envelope"></i> Responder por e-mail
            </a>
        @endif
    </div>
@endif

<div class="card mb-3">
    <div class="card-header">Pedido</div>
    <div class="card-body row g-3">
        <div class="col-12">
            <label class="form-label">Nome completo</label>
            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $pedido->nome) }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $pedido->email) }}">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">WhatsApp (mensagem)</label>
            <input type="tel" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                   value="{{ old('whatsapp', $pedido->whatsapp_formatado) }}" placeholder="(11) 99999-9999">
            @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Assunto</label>
            <select name="assunto" class="form-select @error('assunto') is-invalid @enderror">
                @foreach (\App\Models\PedidoApoio::ASSUNTOS as $assunto)
                    <option value="{{ $assunto }}" @selected(old('assunto', $pedido->assunto) === $assunto)>{{ $assunto }}</option>
                @endforeach
            </select>
            @error('assunto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Mensagem</label>
            <textarea name="mensagem" rows="6" class="form-control @error('mensagem') is-invalid @enderror">{{ old('mensagem', $pedido->mensagem) }}</textarea>
            @error('mensagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Atendimento (uso interno, não aparece no site)</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach (\App\Models\PedidoApoio::STATUS as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(old('status', $pedido->status) === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Anotações da equipe</label>
            <textarea name="anotacoes" rows="4" class="form-control @error('anotacoes') is-invalid @enderror"
                      placeholder="Quem atendeu, o que foi orientado, próximos passos...">{{ old('anotacoes', $pedido->anotacoes) }}</textarea>
            @error('anotacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
