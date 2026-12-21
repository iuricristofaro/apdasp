@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
           Editar Galeria das Fotos
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="{{ route('imagens.index') }}">Galeria das Fotos</a></li>
            <li class="active">Editar Galeria das Fotos</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            @if ($errors->any())
                <div class="alert alert-success hide-msg icon-asterisk message-red" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                    <ul class="errors">
                        @foreach ($errors->all() as $error)
                            <li class="error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(Session()->exists('message') )
                <div class="alert alert-success hide-msg icon-asterisk message-green" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                    {!! Session::get('message') !!}
                </div>
            @endif

            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                    <h3 class="box-title">Dados Cadastrais</h3>
                    </div>
                    <form role="form" action="{{ route('imagens.update',  $registro->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="nav_tabs_content">
                            <div class="form-group">
                                <label>Titulo</label>
                                <input type="text" name="titulo" class="form-control" placeholder="Titulo" value="{{ isset($registro->titulo) ? $registro->titulo : '' }}">
                            </div>

                            <div class="form-group">
                                <label>Descrição</label>
                                <input type="text" name="descricao" class="form-control" placeholder="Descrição" value="{{ isset($registro->descricao) ? $registro->descricao : '' }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputFile">imagens</label>
                                <input type="file" name="imagem">
                            </div>
                            
                            <h3>Tamanhos gerados</h3>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-image">
                                            <img class="materialboxed" src="{{$registro->pequenaUrl()}}">

                                        </div>
                                        <div class="card-content">
                                            <strong>Pequena</strong>
                                            <p></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

