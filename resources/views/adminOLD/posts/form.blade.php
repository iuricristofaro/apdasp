<div class="card-body">
    <div class="mb-3">
        <label for="title" class="form-label">Titulo</label>
        <input type="text" name="title" id="title" class="form-control" placeholder="Titulo" value="{{ old('title', $data->title ?? '') }}">
        @error('title')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="content" class="form-label">Descrição</label>
        
        <textarea id="content" name="content" class="form-control" placeholder="Descrição">{{ old('content', $data->content ?? '') }}</textarea>
        @error('content')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>