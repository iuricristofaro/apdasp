<div class="card-body">
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Nome" value="{{ old('name', $data->name ?? '') }}">
        @error('name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <input type="description" class="form-control" name="description" id="description" placeholder="Descrição" value="{{ old('description', $data->description ?? '') }}">
        @error('description')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>