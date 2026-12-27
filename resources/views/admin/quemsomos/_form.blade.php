<div class="card mb-3">
    <div class="card-header">Topo da página</div>
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                   value="{{ old('titulo', $pagina->titulo ?? 'Quem somos') }}">
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Subtítulo</label>
            <input type="text" name="subtitulo" class="form-control"
                   value="{{ old('subtitulo', $pagina->subtitulo) }}">
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Nossa associação</div>
    <div class="card-body row g-3">
        <div class="col-12">
            <label class="form-label">Título da seção</label>
            <input type="text" name="titulo_secao" class="form-control @error('titulo_secao') is-invalid @enderror"
                   value="{{ old('titulo_secao', $pagina->titulo_secao ?? 'Nossa associação') }}">
            @error('titulo_secao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Texto de fundação</label>
            <textarea name="texto_fundacao" rows="3" class="form-control">{{ old('texto_fundacao', $pagina->texto_fundacao) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">O que a associação faz hoje</label>
            <textarea name="texto_atual" rows="3" class="form-control">{{ old('texto_atual', $pagina->texto_atual) }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Missão, visão e valores</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Missão</label>
            <textarea name="missao" rows="4" class="form-control">{{ old('missao', $pagina->missao) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Visão</label>
            <textarea name="visao" rows="4" class="form-control">{{ old('visao', $pagina->visao) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Valores</label>
            <textarea name="valores" rows="4" class="form-control">{{ old('valores', $pagina->valores) }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Faixa "Faça parte"</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label class="form-label">Título</label>
            <input type="text" name="cta_titulo" class="form-control"
                   value="{{ old('cta_titulo', $pagina->cta_titulo ?? 'Faça parte da APDASP') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Texto do botão</label>
            <input type="text" name="cta_botao" class="form-control"
                   value="{{ old('cta_botao', $pagina->cta_botao ?? 'Associe-se') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Link do botão</label>
            <input type="text" name="cta_url" class="form-control"
                   value="{{ old('cta_url', $pagina->cta_url) }}">
        </div>
    </div>
</div>

<div class="form-check form-switch mb-3">
    <input type="hidden" name="ativo" value="0">
    <input type="checkbox" name="ativo" value="1" class="form-check-input" id="ativo"
           @checked(old('ativo', $pagina->ativo))>
    <label class="form-check-label" for="ativo">Exibir esta versão no site</label>
</div>