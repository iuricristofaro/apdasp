<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-8">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" maxlength="255" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $campeonato->titulo) }}" placeholder="Ex.: Campeonato Paulista de Futebol">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Modalidade</label>
            <select name="esporte_modalidade_id" class="form-select @error('esporte_modalidade_id') is-invalid @enderror">
                <option value="">— sem modalidade —</option>
                @foreach ($modalidades as $modalidade)
                    <option value="{{ $modalidade->id }}"
                            @selected((string) old('esporte_modalidade_id', $campeonato->esporte_modalidade_id) === (string) $modalidade->id)>
                        {{ $modalidade->nome }}
                    </option>
                @endforeach
            </select>
            @error('esporte_modalidade_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($modalidades->isEmpty())
                <div class="form-text text-warning">
                    Nenhuma modalidade cadastrada ainda.
                    <a href="{{ route('admin.esporte.modalidades.create') }}">Cadastrar modalidade</a>
                </div>
            @endif
        </div>

        <div class="col-md-3">
            <label class="form-label">Data</label>
            <input type="date" name="data" class="form-control @error('data') is-invalid @enderror"
                   value="{{ old('data', optional($campeonato->data)->format('Y-m-d')) }}">
            @error('data') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Horário <span class="text-muted">(opcional)</span></label>
            <input type="time" name="hora" class="form-control @error('hora') is-invalid @enderror"
                   value="{{ old('hora', $campeonato->hora) }}">
            @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Local <span class="text-muted">(vazio mostra "A definir")</span></label>
            <input type="text" name="local" maxlength="150" class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $campeonato->local) }}" placeholder="Ex.: Campo da APDASP">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Observações <span class="text-muted">(opcional, uso interno por enquanto)</span></label>
            <textarea name="descricao" rows="3" maxlength="2000"
                      class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $campeonato->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $campeonato->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
