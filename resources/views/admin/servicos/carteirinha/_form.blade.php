@if ($pedido->exists)
    <div class="alert alert-light border">
        Pedido feito em <strong>{{ $pedido->created_at->format('d/m/Y \à\s H:i') }}</strong>.
        @if ($pedido->whatsapp_link)
            <a href="{{ $pedido->whatsapp_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-success ms-2">
                <i class="bi bi-whatsapp"></i> Responder pelo WhatsApp
            </a>
        @endif
        @if ($pedido->email)
            <a href="mailto:{{ $pedido->email }}?subject={{ rawurlencode('APDASP: sua carteirinha de associado') }}"
               class="btn btn-sm btn-outline-secondary ms-1">
                <i class="bi bi-envelope"></i> Responder por e-mail
            </a>
        @endif
        <a href="{{ route('admin.servicos.carteirinha.imprimir', $pedido) }}" target="_blank"
           class="btn btn-sm btn-outline-primary ms-1">
            <i class="bi bi-person-vcard"></i> Ver e imprimir carteirinha
        </a>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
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
                <div class="col-md-6">
                    <label class="form-label">Matrícula</label>
                    <input type="text" name="matricula" maxlength="30"
                           class="form-control @error('matricula') is-invalid @enderror"
                           value="{{ old('matricula', $pedido->matricula) }}">
                    <div class="form-text">Se for primeira via, a equipe define o número.</div>
                    @error('matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipo de pedido</label>
                    <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                        @foreach (\App\Models\PedidoCarteirinha::TIPOS as $tipo)
                            <option value="{{ $tipo }}" @selected(old('tipo', $pedido->tipo) === $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                    @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Atendimento (uso interno, não aparece no site)</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (\App\Models\PedidoCarteirinha::STATUS as $chave => $rotulo)
                            <option value="{{ $chave }}" @selected(old('status', $pedido->status) === $chave)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Validade da carteirinha</label>
                    <input type="date" name="validade" class="form-control @error('validade') is-invalid @enderror"
                           value="{{ old('validade', $pedido->validade?->format('Y-m-d')) }}">
                    @error('validade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Anotações da equipe</label>
                    <textarea name="anotacoes" rows="4" class="form-control @error('anotacoes') is-invalid @enderror"
                              placeholder="Anuidade em dia? Entrega na sede ou por e-mail? Pendências...">{{ old('anotacoes', $pedido->anotacoes) }}</textarea>
                    @error('anotacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Foto 3x4</div>
            <div class="card-body">
                @if ($pedido->exists && $pedido->foto)
                    <a href="{{ route('admin.servicos.carteirinha.foto', $pedido) }}" target="_blank" class="d-block mb-3">
                        <img src="{{ route('admin.servicos.carteirinha.foto', $pedido) }}" alt="Foto de {{ $pedido->nome }}"
                             class="img-thumbnail" style="max-width:180px">
                    </a>
                @endif
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror">
                <div class="form-text">
                    {{ $pedido->exists && $pedido->foto ? 'Escolha outra imagem só se quiser trocar a foto.' : 'JPG, PNG ou WebP, até 5 MB.' }}
                </div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
