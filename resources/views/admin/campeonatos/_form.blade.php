@if ($errors->any())
    <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="form-group {{ $errors->has('nome') ? 'has-error' : '' }}">
            <label for="nome">Nome do campeonato</label>
            <input type="text" class="form-control" id="nome" name="nome" required value="{{ old('nome', $item->nome) }}">
        </div>
        <div class="form-group {{ $errors->has('modalidade') ? 'has-error' : '' }}">
            <label for="modalidade">Modalidade</label>
            <input type="text" class="form-control" id="modalidade" name="modalidade" value="{{ old('modalidade', $item->modalidade) }}">
        </div>
        <div class="form-group {{ $errors->has('data') ? 'has-error' : '' }}">
            <label for="data">Data</label>
            <input type="date" class="form-control" id="data" name="data" required value="{{ old('data', $item->data?->format('Y-m-d')) }}">
        </div>
        <div class="form-group {{ $errors->has('hora') ? 'has-error' : '' }}">
            <label for="hora">Hora</label>
            <input type="text" class="form-control" id="hora" name="hora" value="{{ old('hora', $item->hora) }}">
        </div>
        <div class="form-group {{ $errors->has('local') ? 'has-error' : '' }}">
            <label for="local">Local</label>
            <input type="text" class="form-control" id="local" name="local" value="{{ old('local', $item->local) }}">
        </div>
        <div class="checkbox"><label>
            <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo))> Exibir no site</label></div>
