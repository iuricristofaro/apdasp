<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" maxlength="120" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $evento->titulo) }}" placeholder="Ex.: Assembleia geral">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                @foreach (\App\Models\EventoCalendario::CATEGORIAS as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('categoria', $evento->categoria) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
            @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Data</label>
            <input type="date" name="data_inicio" class="form-control @error('data_inicio') is-invalid @enderror"
                   value="{{ old('data_inicio', optional($evento->data_inicio)->format('Y-m-d')) }}">
            @error('data_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Data final <span class="text-muted">(se durar mais de um dia)</span></label>
            <input type="date" name="data_fim" class="form-control @error('data_fim') is-invalid @enderror"
                   value="{{ old('data_fim', optional($evento->data_fim)->format('Y-m-d')) }}">
            @error('data_fim') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Horário <span class="text-muted">(opcional)</span></label>
            <input type="time" name="horario" class="form-control @error('horario') is-invalid @enderror"
                   value="{{ old('horario', $evento->horario ? substr($evento->horario, 0, 5) : '') }}">
            @error('horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Local <span class="text-muted">(vazio mostra "Local a definir")</span></label>
            <input type="text" name="local" maxlength="150" class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $evento->local) }}" placeholder="Ex.: Sede da associação">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Descrição <span class="text-muted">(uso interno por enquanto)</span></label>
            <textarea name="descricao" rows="3" maxlength="2000"
                      class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $evento->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $evento->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
