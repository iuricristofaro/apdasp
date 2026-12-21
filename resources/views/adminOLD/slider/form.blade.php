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
        <input type="text" class="form-control slider_description" name="description" id="description" placeholder="Descrição" value="{{ old('description', $data->description ?? '') }}">
        @error('description')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label for="url" class="form-label">Nome do Link</label>
        <input type="text" class="form-control" name="url" id="url" placeholder="teste" value="{{ old('url', $slider->url ?? '') }}">
        <small class="form-text text-muted">Digite só um nome simples (ex: "teste") — o link completo será gerado automaticamente.</small>
        @error('url')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Imagem</label>
        <input type="file" name="image" id="image" class="form-control">
        @error('image')
            <span class="text-danger">{{ $message }}</span>
        @enderror
        @if(isset($data) && $data->imagem)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $data->imagem) }}" alt="Imagem atual" class="img-thumbnail" style="max-width: 200px;">
            </div>
        @endif
    </div>
</div>