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
            <label for="nome">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" required value="{{ old('nome', $item->nome) }}">
        </div>
        <div class="form-group {{ $errors->has('descricao') ? 'has-error' : '' }}">
            <label for="descricao">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3">{{ old('descricao', $item->descricao) }}</textarea>
        </div>
        <div class="form-group {{ $errors->has('treinos') ? 'has-error' : '' }}">
            <label for="treinos">Treinos (dia e horário)</label>
            <input type="text" class="form-control" id="treinos" name="treinos" value="{{ old('treinos', $item->treinos) }}">
        </div>
        <div class="form-group {{ $errors->has('local') ? 'has-error' : '' }}">
            <label for="local">Local</label>
            <input type="text" class="form-control" id="local" name="local" value="{{ old('local', $item->local) }}">
        </div>
        <div class="form-group {{ $errors->has('ordem') ? 'has-error' : '' }}">
            <label for="ordem">Ordem</label>
            <input type="number" min="0" class="form-control" id="ordem" name="ordem" value="{{ old('ordem', $item->ordem ?? 0) }}">
        </div>
        <div class="checkbox"><label>
            <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo))> Exibir no site</label></div>
