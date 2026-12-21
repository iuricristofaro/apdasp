<div class="card mb-3">
    <div class="card-body row g-3">

        @if ($foto->exists)
            {{-- Edição: uma foto, troca opcional --}}
            <div class="col-12">
                <label class="form-label">Foto atual</label>
                <div><img src="{{ $foto->miniatura_url }}" alt="" class="rounded" style="max-width:260px"></div>
            </div>
            <div class="col-12">
                <label class="form-label">Trocar foto (opcional)</label>
                <input type="file" name="imagem" accept="image/*"
                       class="form-control @error('imagem') is-invalid @enderror">
                @error('imagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">JPG, PNG ou WebP, até 8 MB.</div>
            </div>
        @else
            {{-- Cadastro: várias fotos de uma vez --}}
            <div class="col-12">
                <label class="form-label">Fotos</label>
                <input type="file" name="imagens[]" accept="image/*" multiple
                       class="form-control @error('imagens') is-invalid @enderror @error('imagens.*') is-invalid @enderror">
                @error('imagens') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @foreach ($errors->get('imagens.*') as $mensagens)
                    @foreach ($mensagens as $mensagem)
                        <div class="invalid-feedback d-block">{{ $mensagem }}</div>
                    @endforeach
                @endforeach
                <div class="form-text">
                    Você pode escolher até 20 fotos de uma vez (JPG, PNG ou WebP, até 8 MB cada).
                    Todas entram na mesma categoria e com a mesma legenda.
                </div>
            </div>
        @endif

        <div class="col-md-6">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                @foreach (\App\Models\FotoGaleria::CATEGORIAS as $cat)
                    <option value="{{ $cat }}" @selected(old('categoria', $foto->categoria) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Ordem</label>
            <input type="number" min="0" name="ordem" class="form-control @error('ordem') is-invalid @enderror"
                   value="{{ old('ordem', $foto->ordem ?? 0) }}">
            @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Menor aparece primeiro. Com o mesmo número, as mais novas vêm antes.</div>
        </div>
        <div class="col-12">
            <label class="form-label">Legenda (opcional)</label>
            <input type="text" name="legenda" maxlength="255" class="form-control @error('legenda') is-invalid @enderror"
                   value="{{ old('legenda', $foto->legenda) }}" placeholder="Final do campeonato, 2026">
            @error('legenda') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $foto->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>
