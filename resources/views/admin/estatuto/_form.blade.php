<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-10">
            <label class="form-label">Título do capítulo</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $capitulo->titulo) }}"
                   placeholder="Capítulo I – Da denominação, sede e fins">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $capitulo->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Texto</label>
            <textarea name="texto" rows="12" class="form-control @error('texto') is-invalid @enderror">{{ old('texto', $capitulo->texto) }}</textarea>
            @error('texto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Quebras de linha são mantidas no site.</div>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $capitulo->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>