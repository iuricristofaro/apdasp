<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-10">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $video->titulo) }}">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $video->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Link do YouTube</label>
            <input type="url" name="url" class="form-control @error('url') is-invalid @enderror"
                   value="{{ old('url', $video->url) }}" placeholder="https://www.youtube.com/watch?v=...">
            @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Cole o endereço do vídeo. Aceita youtube.com/watch, youtu.be e shorts.</div>
            @if ($video->exists)
                <img src="{{ $video->miniatura }}" alt="" class="rounded mt-2"
                     style="width:180px;height:101px;object-fit:cover">
            @endif
        </div>
        <div class="col-12">
            <label class="form-label">Descrição curta</label>
            <input type="text" name="descricao" maxlength="255"
                   class="form-control @error('descricao') is-invalid @enderror"
                   value="{{ old('descricao', $video->descricao) }}">
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $video->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>