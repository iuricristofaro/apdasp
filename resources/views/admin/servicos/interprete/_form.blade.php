@if ($pedido->exists)
    <div class="alert alert-light border">
        Pedido feito em <strong>{{ $pedido->created_at->format('d/m/Y \à\s H:i') }}</strong>.
        @if ($pedido->whatsapp_link)
            <a href="{{ $pedido->whatsapp_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-success ms-2">
                <i class="bi bi-whatsapp"></i> Responder pelo WhatsApp
            </a>
        @endif
        @if ($pedido->email)
            <a href="mailto:{{ $pedido->email }}?subject={{ rawurlencode('APDASP: intérprete de Libras em ' . $pedido->data_evento->format('d/m/Y')) }}"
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
        <div class="col-md-6">
            <label class="form-label">Data</label>
            <input type="date" name="data_evento" class="form-control @error('data_evento') is-invalid @enderror"
                   value="{{ old('data_evento', $pedido->data_evento?->format('Y-m-d')) }}">
            @error('data_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Horário</label>
            <input type="time" name="horario" class="form-control @error('horario') is-invalid @enderror"
                   value="{{ old('horario', $pedido->exists ? $pedido->horario_formatado : '') }}">
            @error('horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Local e tipo de atividade</label>
            <textarea name="local_atividade" rows="4" maxlength="1500"
                      class="form-control @error('local_atividade') is-invalid @enderror"
                      placeholder="Local, tipo de atividade e quanto tempo deve durar">{{ old('local_atividade', $pedido->local_atividade) }}</textarea>
            @error('local_atividade') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Atendimento (uso interno, não aparece no site)</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach (\App\Models\PedidoInterprete::STATUS as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(old('status', $pedido->status) === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-8">
            <label class="form-label">Intérprete escalado</label>
            <input type="text" name="interprete" maxlength="255"
                   class="form-control @error('interprete') is-invalid @enderror"
                   value="{{ old('interprete', $pedido->interprete) }}" placeholder="Nome de quem vai acompanhar">
            @error('interprete') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Anotações da equipe</label>
            <textarea name="anotacoes" rows="4" class="form-control @error('anotacoes') is-invalid @enderror"
                      placeholder="Contato com o solicitante, combinados, valores, pendências...">{{ old('anotacoes', $pedido->anotacoes) }}</textarea>
            @error('anotacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
