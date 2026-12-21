<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-10">
            <label class="form-label">Nome da ação</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $acao->titulo) }}" placeholder="Campanha solidária">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $acao->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Descrição curta</label>
            <textarea name="descricao" rows="4" maxlength="1000"
                      class="form-control @error('descricao') is-invalid @enderror"
                      placeholder="Quem participa, onde e quando acontece.">{{ old('descricao', $acao->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $acao->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>