@extends('admin.layouts.app')

@php
    $campos = \App\Models\AdminHome::SECOES[$secao]['campos'];
    $rotulo = \App\Models\AdminHome::SECOES[$secao]['label'];
    $novo   = !$item->exists;
    $tem    = fn ($n) => in_array($n, $campos);
@endphp

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">{{ $novo ? 'Novo item' : 'Editar item' }} de {{ $rotulo }}</h3>
            </div>

            <form role="form" method="POST" enctype="multipart/form-data"
                  action="{{ $novo ? route('admin.home.store', $secao) : route('admin.home.update', [$secao, $item->id]) }}">
                @csrf
                @unless ($novo) @method('PUT') @endunless

                <div class="box-body">
                    @if ($errors->any())
                        <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                            <ul class="errors">
                                @foreach ($errors->all() as $error)
                                    <li class="error">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group {{ $errors->has('titulo') ? 'has-error' : '' }}">
                        <label for="titulo">{{ $secao === 'parceiros' ? 'Nome' : 'Titulo' }}</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" required value="{{ old('titulo', $item->titulo) }}">
                        @if ($secao === 'slider')<span class="help-block">Use *asteriscos* em volta das palavras que devem ganhar destaque colorido.</span>@endif
                    </div>

                    @if ($tem('descricao'))
                    <div class="form-group">
                        <label for="descricao">{{ $secao === 'noticias' ? 'Resumo' : 'Descrição' }}</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3" maxlength="1000">{{ old('descricao', $item->descricao) }}</textarea>
                    </div>
                    @endif

                    @if ($tem('botao'))
                    <div class="row">
                        <div class="col-md-6 form-group"><label for="botao">Texto do botão 1</label>
                            <input type="text" class="form-control" id="botao" name="botao" maxlength="40" value="{{ old('botao', $item->botao) }}"></div>
                        <div class="col-md-6 form-group"><label for="link">Url do botão 1</label>
                            <input type="text" class="form-control" id="link" name="link" value="{{ old('link', $item->link) }}"></div>
                        <div class="col-md-6 form-group"><label for="botao2">Texto do botão 2</label>
                            <input type="text" class="form-control" id="botao2" name="botao2" maxlength="40" value="{{ old('botao2', $item->botao2) }}"></div>
                        <div class="col-md-6 form-group"><label for="link2">Url do botão 2</label>
                            <input type="text" class="form-control" id="link2" name="link2" value="{{ old('link2', $item->link2) }}"></div>
                        <div class="col-md-6 form-group"><label for="tema">Cor do slide</label>
                            <select class="form-control" id="tema" name="tema">
                                @foreach (\App\Models\AdminHome::TEMAS as $v => $n)
                                    <option value="{{ $v }}" @selected(old('tema', $item->tema ?? 'escuro') === $v)>{{ $n }}</option>
                                @endforeach
                            </select></div>
                        <div class="col-md-6 form-group"><div class="checkbox" style="margin-top:25px"><label>
                            <input type="checkbox" name="forma" value="1" @checked(old('forma', $item->forma))> Mostrar as formas do logotipo</label></div></div>
                    </div>
                    @elseif ($tem('link'))
                    <div class="form-group">
                        <label for="link">Url</label>
                        <input type="text" class="form-control" id="link" name="link" value="{{ old('link', $item->link) }}">
                    </div>
                    @endif

                    <div class="row">
                        @if ($tem('data'))
                        <div class="col-md-4 form-group {{ $errors->has('data') ? 'has-error' : '' }}"><label for="data">Data</label>
                            <input type="date" class="form-control" id="data" name="data" required value="{{ old('data', $item->data?->format('Y-m-d')) }}"></div>
                        @endif
                        @if ($tem('hora'))
                        <div class="col-md-4 form-group"><label for="hora">Hora</label>
                            <input type="text" class="form-control" id="hora" name="hora" placeholder="14h" value="{{ old('hora', $item->hora) }}"></div>
                        @endif
                        @if ($tem('categoria'))
                        <div class="col-md-4 form-group"><label for="categoria">Tipo</label>
                            <select class="form-control" id="categoria" name="categoria" required>
                                @foreach (\App\Models\AdminHome::CATEGORIAS as $v => $n)
                                    <option value="{{ $v }}" @selected(old('categoria', $item->categoria) === $v)>{{ $n }}</option>
                                @endforeach
                            </select></div>
                        @endif
                        @if ($tem('local'))
                        <div class="col-md-12 form-group"><label for="local">Local</label>
                            <input type="text" class="form-control" id="local" name="local" value="{{ old('local', $item->local) }}"></div>
                        @endif
                        @if ($tem('ordem'))
                        <div class="col-md-4 form-group"><label for="ordem">Ordem</label>
                            <input type="number" class="form-control" id="ordem" name="ordem" min="0" value="{{ old('ordem', $item->ordem ?? 0) }}">
                            <span class="help-block">Menor número aparece primeiro.</span></div>
                        @endif
                    </div>

                    @if ($tem('imagem'))
                    <div class="form-group">
                        <label for="imagem">{{ $secao === 'parceiros' ? 'Logo' : 'Imagem' }} (até 2 MB)</label>
                        <input type="file" id="imagem" name="imagem" accept="image/*">
                        @if ($item->imagem)
                            <p style="margin-top:8px"><img src="{{ url("storage/{$item->imagem}") }}" style="width:50px; height:50px;" alt=""> Envie outro arquivo só para substituir.</p>
                        @endif
                    </div>
                    @endif

                    <div class="checkbox"><label>
                        <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo))> Exibir na Home</label></div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('admin.home.index', $secao) }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
        </div>
    </div>
</section>
@endsection
