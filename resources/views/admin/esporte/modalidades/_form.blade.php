<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-9">
            <label class="form-label">Nome da modalidade</label>
            <input type="text" name="nome" maxlength="100" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $modalidade->nome) }}" placeholder="Ex.: Futsal">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Ordem no site</label>
            <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $modalidade->ordem) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Descrição curta <span class="text-muted">(até 255 caracteres)</span></label>
            <input type="text" name="descricao" maxlength="255" class="form-control @error('descricao') is-invalid @enderror"
                   value="{{ old('descricao', $modalidade->descricao) }}" placeholder="Ex.: Categorias, treinos e campeonatos.">
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Dia e horário do treino</label>
            <input type="text" name="treino_dia_horario" maxlength="150"
                   class="form-control @error('treino_dia_horario') is-invalid @enderror"
                   value="{{ old('treino_dia_horario', $modalidade->treino_dia_horario) }}" placeholder="Ex.: Sábados, 9h às 11h">
            @error('treino_dia_horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Local do treino</label>
            <input type="text" name="treino_local" maxlength="150"
                   class="form-control @error('treino_local') is-invalid @enderror"
                   value="{{ old('treino_local', $modalidade->treino_local) }}" placeholder="Ex.: Quadra da sede">
            @error('treino_local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $modalidade->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
