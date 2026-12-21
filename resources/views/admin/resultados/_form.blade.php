@if ($errors->any())
    <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="form-group {{ $errors->has('competicao') ? 'has-error' : '' }}">
            <label for="competicao">Competição</label>
            <input type="text" class="form-control" id="competicao" name="competicao" required value="{{ old('competicao', $item->competicao) }}">
        </div>
        <div class="form-group {{ $errors->has('data') ? 'has-error' : '' }}">
            <label for="data">Data</label>
            <input type="date" class="form-control" id="data" name="data" required value="{{ old('data', $item->data?->format('Y-m-d')) }}">
        </div>
        <div class="form-group {{ $errors->has('mandante') ? 'has-error' : '' }}">
            <label for="mandante">Mandante</label>
            <input type="text" class="form-control" id="mandante" name="mandante" value="{{ old('mandante', $item->mandante) }}">
        </div>
        <div class="form-group {{ $errors->has('placar') ? 'has-error' : '' }}">
            <label for="placar">Placar (ex.: 2 x 1)</label>
            <input type="text" class="form-control" id="placar" name="placar" value="{{ old('placar', $item->placar) }}">
        </div>
        <div class="form-group {{ $errors->has('visitante') ? 'has-error' : '' }}">
            <label for="visitante">Visitante</label>
            <input type="text" class="form-control" id="visitante" name="visitante" value="{{ old('visitante', $item->visitante) }}">
        </div>
        <div class="form-group {{ $errors->has('resultado') ? 'has-error' : '' }}">
            <label for="resultado">Resultado</label>
            <select class="form-control" id="resultado" name="resultado">
                <option value="">—</option>
                @foreach (['V' => 'Vitória', 'E' => 'Empate', 'D' => 'Derrota'] as $v => $nome)
                    <option value="{{ $v }}" @selected(old('resultado', $item->resultado) === $v)>{{ $nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="checkbox"><label>
            <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo))> Exibir no site</label></div>
