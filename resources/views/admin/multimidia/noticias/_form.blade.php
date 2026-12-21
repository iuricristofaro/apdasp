<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-md-9">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $noticia->titulo) }}">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Data de publicação</label>
            <input type="date" name="data_publicacao" class="form-control @error('data_publicacao') is-invalid @enderror"
                   value="{{ old('data_publicacao', optional($noticia->data_publicacao)->format('Y-m-d')) }}">
            @error('data_publicacao') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Data futura = notícia agendada.</div>
        </div>
        <div class="col-12">
            <label class="form-label">Resumo (aparece no cartão)</label>
            <textarea name="resumo" rows="2" maxlength="300"
                      class="form-control @error('resumo') is-invalid @enderror"
                      placeholder="Resumo curto da notícia em até duas linhas.">{{ old('resumo', $noticia->resumo) }}</textarea>
            @error('resumo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Até 300 caracteres.</div>
        </div>
        <div class="col-12">
            <label class="form-label">Texto da notícia</label>
            <textarea name="conteudo" rows="14" class="form-control @error('conteudo') is-invalid @enderror">{{ old('conteudo', $noticia->conteudo) }}</textarea>
            @error('conteudo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Deixe uma linha em branco entre os parágrafos.</div>
        </div>
        <div class="col-12">
            <label class="form-label">Foto de capa (opcional)</label>
            <input type="file" name="capa" accept="image/*"
                   class="form-control @error('capa') is-invalid @enderror">
            @error('capa') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG ou WebP, até 8 MB. Sem capa, o cartão mostra um fundo azul.</div>
            @if ($noticia->capa_mini_url)
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="{{ $noticia->capa_mini_url }}" alt="" class="rounded" style="width:160px">
                    <div class="form-check">
                        <input type="checkbox" name="remover_capa" value="1" class="form-check-input" id="remover_capa">
                        <label class="form-check-label" for="remover_capa">Remover capa</label>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
                       @checked(old('ativo', $noticia->ativo))>
                <label class="form-check-label" for="ativo">Exibir no site</label>
            </div>
        </div>
    </div>
</div>
