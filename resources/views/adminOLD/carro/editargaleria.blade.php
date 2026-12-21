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
            

            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                    <h3 class="box-title">Dados Cadastrais</h3>
                    </div>
                    <form role="form" action="{{ route('galeria.update',  $registro) }}" method="post" enctype="multipart/form-data">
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
                                <label>Ordem</label>
                                <input type="text" name="ordem" class="form-control" placeholder="Ordem" value="{{ isset($registro->ordem) ? $registro->ordem : '' }}{{old('ordem')}}">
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

