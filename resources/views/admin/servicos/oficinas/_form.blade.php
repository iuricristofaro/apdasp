<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-9">
            <label class="form-label">Nome do curso ou oficina</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $oficina->titulo) }}">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Ordem no site</label>
            <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $oficina->ordem) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-5">
            <label class="form-label">Dia e horário</label>
            <input type="text" name="dia_horario" maxlength="150"
                   class="form-control @error('dia_horario') is-invalid @enderror"
                   value="{{ old('dia_horario', $oficina->dia_horario) }}" placeholder="Ex.: Sábados, 14h às 16h">
            @error('dia_horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label class="form-label">Local</label>
            <input type="text" name="local" maxlength="150"
                   class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $oficina->local) }}" placeholder="Ex.: Sede da APDASP">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Vagas</label>
            <input type="number" name="vagas" min="0" class="form-control @error('vagas') is-invalid @enderror"
                   value="{{ old('vagas', $oficina->vagas) }}" placeholder="sem limite">
            @error('vagas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Descrição <span class="text-muted">(opcional, aparece abaixo do título)</span></label>
            <textarea name="descricao" rows="3" maxlength="1000"
                      class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $oficina->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <input type="hidden" name="inscricoes_abertas" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="inscricoes_abertas"
                       name="inscricoes_abertas" value="1" @checked(old('inscricoes_abertas', $oficina->inscricoes_abertas))>
                <label class="form-check-label" for="inscricoes_abertas">Inscrições abertas</label>
            </div>
        </div>
        <div class="col-md-6">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo"
                       name="ativo" value="1" @checked(old('ativo', $oficina->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
