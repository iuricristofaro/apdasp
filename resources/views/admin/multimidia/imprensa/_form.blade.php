<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-12">
            <label class="form-label">Título da matéria</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $materia->titulo) }}" placeholder="Título da matéria sobre a APDASP">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Data</label>
            <input type="date" name="data" class="form-control @error('data') is-invalid @enderror"
                   value="{{ old('data', optional($materia->data)->format('Y-m-d')) }}">
            @error('data') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-8">
            <label class="form-label">Veículo</label>
            <select name="veiculo" class="form-select @error('veiculo') is-invalid @enderror">
                @foreach (\App\Models\ImprensaMateria::VEICULOS as $veiculo)
                    <option value="{{ $veiculo }}" @selected(old('veiculo', $materia->veiculo) === $veiculo)>{{ $veiculo }}</option>
                @endforeach
            </select>
            @error('veiculo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Link da matéria (opcional)</label>
            <input type="url" name="url" class="form-control @error('url') is-invalid @enderror"
                   value="{{ old('url', $materia->url) }}" placeholder="https://...">
            @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Sem link, o título aparece no site sem ser clicável.</div>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $materia->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>
