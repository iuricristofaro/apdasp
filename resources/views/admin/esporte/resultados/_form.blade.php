<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-3">
            <label class="form-label">Data do jogo</label>
            <input type="date" name="data" class="form-control @error('data') is-invalid @enderror"
                   value="{{ old('data', optional($resultado->data)->format('Y-m-d')) }}">
            @error('data') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label class="form-label">Competição</label>
            <input type="text" name="competicao" list="lista-competicoes" maxlength="120"
                   class="form-control @error('competicao') is-invalid @enderror"
                   value="{{ old('competicao', $resultado->competicao) }}" placeholder="Ex.: Campeonato Paulista">
            <datalist id="lista-competicoes">
                @foreach ($competicoes as $competicao)
                    <option value="{{ $competicao }}">
                @endforeach
            </datalist>
            @error('competicao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Modalidade <span class="text-muted">(opcional)</span></label>
            <select name="esporte_modalidade_id" class="form-select @error('esporte_modalidade_id') is-invalid @enderror">
                <option value="">— sem modalidade —</option>
                @foreach ($modalidades as $modalidade)
                    <option value="{{ $modalidade->id }}"
                            @selected((string) old('esporte_modalidade_id', $resultado->esporte_modalidade_id) === (string) $modalidade->id)>
                        {{ $modalidade->nome }}
                    </option>
                @endforeach
            </select>
            @error('esporte_modalidade_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-5">
            <label class="form-label">Mandante</label>
            <input type="text" name="mandante" maxlength="100" class="form-control @error('mandante') is-invalid @enderror"
                   value="{{ old('mandante', $resultado->mandante) }}">
            @error('mandante') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-1">
            <label class="form-label">Gols</label>
            <input type="number" name="gols_mandante" min="0" max="999"
                   class="form-control @error('gols_mandante') is-invalid @enderror"
                   value="{{ old('gols_mandante', $resultado->gols_mandante) }}">
            @error('gols_mandante') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-1">
            <label class="form-label">Gols</label>
            <input type="number" name="gols_visitante" min="0" max="999"
                   class="form-control @error('gols_visitante') is-invalid @enderror"
                   value="{{ old('gols_visitante', $resultado->gols_visitante) }}">
            @error('gols_visitante') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label class="form-label">Visitante</label>
            <input type="text" name="visitante" maxlength="100" class="form-control @error('visitante') is-invalid @enderror"
                   value="{{ old('visitante', $resultado->visitante) }}" placeholder="Nome do time adversário">
            @error('visitante') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <div class="form-text mb-2">
                A coluna <strong>Resultado</strong> (vitória, empate ou derrota) é calculada sozinha quando o nome de um dos times
                contém "{{ \App\Models\EsporteResultado::NOSSO_TIME }}".
            </div>
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $resultado->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>
