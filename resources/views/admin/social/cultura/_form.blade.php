<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" maxlength="255" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $atividade->titulo) }}" placeholder="Ex.: Confraternização de fim de ano">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                @foreach (\App\Models\CulturaAtividade::CATEGORIAS as $valor => $nome)
                    <option value="{{ $valor }}" @selected(old('categoria', $atividade->categoria) === $valor)>{{ $nome }}</option>
                @endforeach
            </select>
            @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Data</label>
            <input type="date" name="data" class="form-control @error('data') is-invalid @enderror"
                   value="{{ old('data', optional($atividade->data)->format('Y-m-d')) }}">
            @error('data') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Horário <span class="text-muted">(opcional)</span></label>
            <input type="time" name="hora" class="form-control @error('hora') is-invalid @enderror"
                   value="{{ old('hora', $atividade->hora) }}">
            @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Local <span class="text-muted">(vazio mostra "Local a definir")</span></label>
            <input type="text" name="local" maxlength="150" class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $atividade->local) }}" placeholder="Ex.: Sede da associação">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Descrição <span class="text-muted">(opcional, uso interno por enquanto)</span></label>
            <textarea name="descricao" rows="3" maxlength="2000"
                      class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $atividade->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $atividade->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
