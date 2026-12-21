<div class="card mb-3">
    <div class="card-header">Jogo</div>
    <div class="card-body row g-3">
        <div class="col-md-3">
            <label class="form-label">Data</label>
            <input type="date" name="data_jogo" class="form-control @error('data_jogo') is-invalid @enderror"
                   value="{{ old('data_jogo', $jogo->data_jogo?->format('Y-m-d')) }}">
            @error('data_jogo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Horário <span class="text-muted">(opcional)</span></label>
            <input type="time" name="horario" class="form-control @error('horario') is-invalid @enderror"
                   value="{{ old('horario', $jogo->exists && $jogo->horario ? substr($jogo->horario, 0, 5) : '') }}">
            @error('horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Competição</label>
            <input type="text" name="competicao" maxlength="60" list="competicoes"
                   class="form-control @error('competicao') is-invalid @enderror"
                   value="{{ old('competicao', $jogo->competicao) }}">
            <datalist id="competicoes">
                @foreach (\App\Models\FutebolJogo::COMPETICOES as $c)
                    <option value="{{ $c }}">
                @endforeach
            </datalist>
            @error('competicao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Time adversário</label>
            <input type="text" name="adversario" maxlength="100" class="form-control @error('adversario') is-invalid @enderror"
                   value="{{ old('adversario', $jogo->adversario) }}">
            @error('adversario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Mando de campo</label>
            <select name="mando" class="form-select @error('mando') is-invalid @enderror">
                @foreach (\App\Models\FutebolJogo::MANDOS as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(old('mando', $jogo->mando) === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
            <div class="form-text">Define a ordem no site: "APDASP x Adversário" (casa) ou "Adversário x APDASP" (fora).</div>
            @error('mando') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Local <span class="text-muted">(opcional)</span></label>
            <input type="text" name="local" maxlength="150" class="form-control @error('local') is-invalid @enderror"
                   value="{{ old('local', $jogo->local) }}" placeholder="Ex.: Campo da sede, Campo do adversário">
            @error('local') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Situação e placar</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Situação</label>
            <select name="situacao" id="situacao" class="form-select @error('situacao') is-invalid @enderror">
                @foreach (\App\Models\FutebolJogo::SITUACOES as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(old('situacao', $jogo->situacao) === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
            <div class="form-text">
                Agendado e Adiado aparecem em "Próximos jogos". Realizado aparece em "Últimos resultados". Cancelado não aparece no site.
            </div>
            @error('situacao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-8" id="bloco-placar">
            <div class="row g-3">
                <div class="col-6">
                    <label class="form-label">Gols da APDASP</label>
                    <input type="number" name="gols_apdasp" min="0" max="99"
                           class="form-control @error('gols_apdasp') is-invalid @enderror"
                           value="{{ old('gols_apdasp', $jogo->gols_apdasp) }}">
                    @error('gols_apdasp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6">
                    <label class="form-label">Gols do adversário</label>
                    <input type="number" name="gols_adversario" min="0" max="99"
                           class="form-control @error('gols_adversario') is-invalid @enderror"
                           value="{{ old('gols_adversario', $jogo->gols_adversario) }}">
                    @error('gols_adversario') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // O placar só aparece quando a situação é "Realizado".
    (function () {
        const situacao = document.getElementById('situacao');
        const bloco    = document.getElementById('bloco-placar');
        function atualizar() { bloco.style.display = situacao.value === 'realizado' ? '' : 'none'; }
        situacao.addEventListener('change', atualizar);
        atualizar();
    })();
</script>
