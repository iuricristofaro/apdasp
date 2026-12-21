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
        <div class="form-group {{ $errors->has('modalidade') ? 'has-error' : '' }}">
            <label for="modalidade">Modalidade</label>
            <input type="text" class="form-control" id="modalidade" name="modalidade" value="{{ old('modalidade', $item->modalidade) }}">
        </div>
        <div class="form-group {{ $errors->has('foto') ? 'has-error' : '' }}">
            <label for="foto">Foto (até 2 MB)</label>
            <input type="file" id="foto" name="foto" accept="image/*">
            @if ($item->foto)<p style="margin-top:8px"><img src="{{ url("storage/{$item->foto}") }}" style="width:50px; height:50px;" alt=""> Envie outro arquivo só para substituir.</p>@endif
        </div>
        <div class="form-group {{ $errors->has('ordem') ? 'has-error' : '' }}">
            <label for="ordem">Ordem</label>
            <input type="number" min="0" class="form-control" id="ordem" name="ordem" value="{{ old('ordem', $item->ordem ?? 0) }}">
        </div>
        <div class="checkbox"><label>
            <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo))> Exibir no site</label></div>
