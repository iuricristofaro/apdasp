@php($tipoAtual = old('tipo', $midia->tipo ?: 'foto'))

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror">
                        @foreach (\App\Models\FutebolMidia::TIPOS as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected($tipoAtual === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                    @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8">
                    <label class="form-label" id="rotulo-titulo">Legenda</label>
                    <input type="text" name="titulo" maxlength="120" class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $midia->titulo) }}">
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 campo-video">
                    <label class="form-label">Descrição curta</label>
                    <input type="text" name="descricao" maxlength="200" class="form-control @error('descricao') is-invalid @enderror"
                           value="{{ old('descricao', $midia->descricao) }}" placeholder="Ex.: Melhores momentos, com legenda.">
                    @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 campo-video">
                    <label class="form-label">Link do vídeo</label>
                    <input type="url" name="video_url" maxlength="300" class="form-control @error('video_url') is-invalid @enderror"
                           value="{{ old('video_url', $midia->video_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                    <div class="form-text">Cole o link do YouTube ou Vimeo. Prefira vídeos com legenda ou janela de Libras.</div>
                    @error('video_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ordem no site</label>
                    <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                           value="{{ old('ordem', $midia->ordem) }}">
                    @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8 d-flex align-items-end">
                    <input type="hidden" name="ativo" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                               @checked(old('ativo', $midia->ativo))>
                        <label class="form-check-label" for="ativo">Mostrar no site</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><span id="rotulo-imagem">Foto</span></div>
            <div class="card-body">
                @if ($midia->exists && $midia->mini_url)
                    <img src="{{ $midia->mini_url }}" alt="" class="img-fluid rounded mb-3">
                    <div class="form-check mb-3 campo-video">
                        <input class="form-check-input" type="checkbox" name="remover_imagem" id="remover_imagem" value="1">
                        <label class="form-check-label" for="remover_imagem">Remover a capa</label>
                    </div>
                @endif
                <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('imagem') is-invalid @enderror">
                <div class="form-text" id="ajuda-imagem">
                    JPG, PNG ou WebP, até 5 MB. A foto é pública: use só com autorização de quem aparece (de responsáveis, se for menor).
                </div>
                @error('imagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var tipo = document.getElementById('tipo');
        function atualizar() {
            var video = tipo.value === 'video';
            document.querySelectorAll('.campo-video').forEach(function (el) { el.style.display = video ? '' : 'none'; });
            document.getElementById('rotulo-titulo').textContent = video ? 'Título do vídeo' : 'Legenda da foto';
            document.getElementById('rotulo-imagem').textContent = video ? 'Capa (opcional)' : 'Foto';
            document.getElementById('ajuda-imagem').dataset.video = video ? '1' : '';
        }
        tipo.addEventListener('change', atualizar);
        atualizar();
    })();
</script>
