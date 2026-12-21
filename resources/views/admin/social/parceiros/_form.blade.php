<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $parceiro->nome) }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $parceiro->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Site (opcional)</label>
            <input type="url" name="site" class="form-control @error('site') is-invalid @enderror"
                   value="{{ old('site', $parceiro->site) }}" placeholder="https://www.exemplo.com.br">
            @error('site') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Logo (opcional)</label>
            <input type="file" name="logo" accept="image/*"
                   class="form-control @error('logo') is-invalid @enderror">
            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG ou WebP, até 2 MB. Sem logo, o site mostra o nome.</div>
            @if ($parceiro->logo_url)
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="{{ $parceiro->logo_url }}" alt="" style="height:48px;max-width:120px;object-fit:contain">
                    <div class="form-check">
                        <input type="checkbox" name="remover_logo" value="1" class="form-check-input" id="remover_logo">
                        <label class="form-check-label" for="remover_logo">Remover logo</label>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $parceiro->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>