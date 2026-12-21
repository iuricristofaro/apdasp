<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $membro->nome) }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Cargo</label>
            <input type="text" name="cargo" class="form-control @error('cargo') is-invalid @enderror"
                   value="{{ old('cargo', $membro->cargo) }}" placeholder="Presidente, Diretor(a) de Esportes...">
            @error('cargo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Mandato</label>
            <input type="text" name="mandato" class="form-control @error('mandato') is-invalid @enderror"
                   value="{{ old('mandato', $membro->mandato) }}" placeholder="2024-2027">
            @error('mandato') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $membro->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Foto (opcional)</label>
            <input type="file" name="foto" accept="image/*"
                   class="form-control @error('foto') is-invalid @enderror">
            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($membro->foto_url)
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="{{ $membro->foto_url }}" alt="" class="rounded-circle"
                         style="width:56px;height:56px;object-fit:cover">
                    <div class="form-check">
                        <input type="checkbox" name="remover_foto" value="1" class="form-check-input" id="remover_foto">
                        <label class="form-check-label" for="remover_foto">Remover foto</label>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $membro->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>