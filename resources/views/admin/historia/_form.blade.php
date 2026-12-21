<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Ano ou título</label>
            <input type="text" name="ano" class="form-control @error('ano') is-invalid @enderror"
                   value="{{ old('ano', $marco->ano) }}" placeholder="1993, 2005, Hoje...">
            @error('ano') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $marco->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Texto</label>
            <textarea name="texto" rows="4" class="form-control @error('texto') is-invalid @enderror">{{ old('texto', $marco->texto) }}</textarea>
            @error('texto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $marco->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>