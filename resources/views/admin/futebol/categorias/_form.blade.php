<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-9">
            <label class="form-label">Nome da categoria</label>
            <input type="text" name="nome" maxlength="100" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $categoria->nome) }}" placeholder="Ex.: Sub-17">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Ordem no site</label>
            <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $categoria->ordem) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" rows="2" maxlength="300"
                      class="form-control @error('descricao') is-invalid @enderror"
                      placeholder="Ex.: Equipe principal, a partir de 18 anos.">{{ old('descricao', $categoria->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Treinos: dia e horário</label>
            <input type="text" name="treino_horario" maxlength="150"
                   class="form-control @error('treino_horario') is-invalid @enderror"
                   value="{{ old('treino_horario', $categoria->treino_horario) }}" placeholder="Ex.: Quartas, 19h às 21h">
            @error('treino_horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Treinos: local</label>
            <input type="text" name="treino_local" maxlength="150"
                   class="form-control @error('treino_local') is-invalid @enderror"
                   value="{{ old('treino_local', $categoria->treino_local) }}" placeholder="Ex.: Campo da sede">
            @error('treino_local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $categoria->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
