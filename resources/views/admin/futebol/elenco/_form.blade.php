<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body row g-3">
                <div class="col-md-9">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" maxlength="100" class="form-control @error('nome') is-invalid @enderror"
                           value="{{ old('nome', $membro->nome) }}">
                    @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nº da camisa</label>
                    <input type="number" name="numero" min="0" max="999" class="form-control @error('numero') is-invalid @enderror"
                           value="{{ old('numero', $membro->numero) }}">
                    @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Posição</label>
                    <select name="posicao" id="posicao" class="form-select @error('posicao') is-invalid @enderror">
                        @foreach (\App\Models\ElencoMembro::POSICOES as $posicao => $titulo)
                            <option value="{{ $posicao }}" @selected(old('posicao', $membro->posicao) === $posicao)>{{ $posicao }}</option>
                        @endforeach
                    </select>
                    @error('posicao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6" id="campo-funcao">
                    <label class="form-label">Função <span class="text-muted">(comissão técnica)</span></label>
                    <input type="text" name="funcao" maxlength="60" class="form-control @error('funcao') is-invalid @enderror"
                           value="{{ old('funcao', $membro->funcao) }}" placeholder="Ex.: Técnico, Auxiliar, Preparador físico">
                    @error('funcao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ordem <span class="text-muted">(opcional)</span></label>
                    <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                           value="{{ old('ordem', $membro->ordem) }}">
                    <div class="form-text">Dentro da seção, aparecem primeiro os menores. Em empate, vale o nº da camisa.</div>
                    @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8 d-flex align-items-center">
                    <input type="hidden" name="ativo" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                               @checked(old('ativo', $membro->ativo))>
                        <label class="form-check-label" for="ativo">Mostrar no site</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Foto <span class="text-muted">(opcional)</span></div>
            <div class="card-body">
                @if ($membro->exists && $membro->mini_url)
                    <img src="{{ $membro->mini_url }}" alt="" class="rounded-circle mb-3"
                         style="width:110px;height:110px;object-fit:cover">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remover_foto" id="remover_foto" value="1">
                        <label class="form-check-label" for="remover_foto">Remover a foto</label>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror">
                <div class="form-text">
                    Sem foto, o site mostra o número da camisa. JPG, PNG ou WebP, até 5 MB. A foto é pública: use só com a autorização da pessoa.
                </div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<script>
    // O campo "Função" só aparece para a comissão técnica.
    (function () {
        const select = document.getElementById('posicao');
        const campo  = document.getElementById('campo-funcao');
        function atualizar() { campo.style.display = select.value === @json(\App\Models\ElencoMembro::COMISSAO) ? '' : 'none'; }
        select.addEventListener('change', atualizar);
        atualizar();
    })();
</script>
