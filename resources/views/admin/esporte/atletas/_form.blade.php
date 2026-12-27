<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body row g-3">
                <div class="col-12">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" maxlength="100" class="form-control @error('nome') is-invalid @enderror"
                           value="{{ old('nome', $atleta->nome) }}">
                    @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label">Modalidade</label>
                    <select name="esporte_modalidade_id" class="form-select @error('esporte_modalidade_id') is-invalid @enderror">
                        <option value="">— sem modalidade —</option>
                        @foreach ($modalidades as $modalidade)
                            <option value="{{ $modalidade->id }}"
                                    @selected((string) old('esporte_modalidade_id', $atleta->esporte_modalidade_id) === (string) $modalidade->id)>
                                {{ $modalidade->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('esporte_modalidade_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($modalidades->isEmpty())
                        <div class="form-text text-warning">
                            Nenhuma modalidade cadastrada ainda.
                            <a href="{{ route('admin.esporte.modalidades.create') }}">Cadastrar modalidade</a>
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ordem <span class="text-muted">(opcional)</span></label>
                    <input type="number" name="ordem" min="0" class="form-control @error('ordem') is-invalid @enderror"
                           value="{{ old('ordem', $atleta->ordem) }}">
                    @error('ordem') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <input type="hidden" name="ativo" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                               @checked(old('ativo', $atleta->ativo))>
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
                @if ($atleta->exists && $atleta->mini_url)
                    <img src="{{ $atleta->mini_url }}" alt="" class="rounded-circle mb-3"
                         style="width:110px;height:110px;object-fit:cover">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remover_foto" id="remover_foto" value="1">
                        <label class="form-check-label" for="remover_foto">Remover a foto</label>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror">
                <div class="form-text">
                    Sem foto, o site mostra a inicial do nome. JPG, PNG ou WebP, até 5 MB.
                    A foto é pública: use só com a autorização da pessoa (de um responsável, se for menor de 18 anos).
                </div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
