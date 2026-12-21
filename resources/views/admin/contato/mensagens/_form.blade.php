@if ($mensagem->exists)
    <div class="alert alert-light border">
        Recebida em <strong>{{ $mensagem->created_at->format('d/m/Y \à\s H:i') }}</strong>.
        @if ($mensagem->consentimento_em)
            Autorizou o uso dos dados em {{ $mensagem->consentimento_em->format('d/m/Y') }}.
        @endif
        @if ($mensagem->whatsapp_link)
            <a href="{{ $mensagem->whatsapp_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-success ms-2">
                <i class="bi bi-whatsapp"></i> Responder pelo WhatsApp
            </a>
        @endif
        @if ($mensagem->email)
            <a href="mailto:{{ $mensagem->email }}?subject={{ rawurlencode('APDASP: ' . $mensagem->assunto) }}"
               class="btn btn-sm btn-outline-secondary ms-1">
                <i class="bi bi-envelope"></i> Responder por e-mail
            </a>
        @endif
    </div>
@endif

<div class="card mb-3">
    <div class="card-header">Mensagem</div>
    <div class="card-body row g-3">
        <div class="col-12">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $mensagem->nome) }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $mensagem->email) }}">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                   value="{{ old('whatsapp', $mensagem->whatsapp_formatado) }}" placeholder="(11) 99999-9999">
            @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Assunto</label>
            <select name="assunto" class="form-select @error('assunto') is-invalid @enderror">
                @foreach (\App\Models\MensagemContato::ASSUNTOS as $a)
                    <option value="{{ $a }}" @selected(old('assunto', $mensagem->assunto) === $a)>{{ $a }}</option>
                @endforeach
            </select>
            @error('assunto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Mensagem</label>
            <textarea name="mensagem" rows="6" maxlength="3000"
                      class="form-control @error('mensagem') is-invalid @enderror">{{ old('mensagem', $mensagem->mensagem) }}</textarea>
            @error('mensagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Atendimento (interno)</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach (\App\Models\MensagemContato::STATUS as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('status', $mensagem->status) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Anotações <span class="text-muted">(só a equipe vê)</span></label>
            <textarea name="anotacoes" rows="3" maxlength="3000"
                      class="form-control @error('anotacoes') is-invalid @enderror">{{ old('anotacoes', $mensagem->anotacoes) }}</textarea>
            @error('anotacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
