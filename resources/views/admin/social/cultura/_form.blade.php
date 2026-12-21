<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $atividade->titulo) }}" placeholder="Encontro cultural">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                @foreach (\App\Models\AtividadeCultural::CATEGORIAS as $cat)
                    <option value="{{ $cat }}" @selected(old('categoria', $atividade->categoria) === $cat)>{{ $cat }}</option>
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
            <label class="form-label">Hora (opcional)</label>
            <input type="time" name="hora" class="form-control @error('hora') is-invalid @enderror"
                   value="{{ old('hora', $atividade->hora ? substr($atividade->hora, 0, 5) : null) }}">
            @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Local (opcional)</label>
            <input type="text" name="local" class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $atividade->local) }}" placeholder="Sede da associação">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Descrição (opcional)</label>
            <textarea name="descricao" rows="4" class="form-control">{{ old('descricao', $atividade->descricao) }}</textarea>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $atividade->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>