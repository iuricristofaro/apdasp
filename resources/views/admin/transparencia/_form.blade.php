<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Documento</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $documento->titulo) }}"
                   placeholder="Balanço patrimonial, Prestação de contas...">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Ano</label>
            <input type="number" name="ano" min="1990" max="{{ date('Y') + 1 }}"
                   class="form-control @error('ano') is-invalid @enderror"
                   value="{{ old('ano', $documento->ano) }}">
            @error('ano') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Arquivo PDF</label>
            <input type="file" name="arquivo" accept="application/pdf"
                   class="form-control @error('arquivo') is-invalid @enderror">
            @error('arquivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($documento->exists)
                <div class="form-text">
                    Atual:
                    <a href="{{ $documento->url }}" target="_blank">{{ $documento->nome_original }}</a>.
                    Envie outro arquivo só se quiser substituí-lo.
                </div>
            @else
                <div class="form-text">Somente PDF, até 10 MB.</div>
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $documento->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>