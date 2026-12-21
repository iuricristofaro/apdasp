@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Teste - 2
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="{{ route('teste2.index') }}">Teste - 2</a></li>
            <li class="active">Ver Todos de Teste - 2</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="user-bottom">
                    <a href="{{ route('teste2.create') }}" class="btn btn-primary"><i class="fa fa-user-plus"></i> Cliente</a>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Teste - 2</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Titulo</th>
                                    <th>Url</th>
                                    <th>Imagem</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($registros as $registro)
                                    <tr>
                                        <td>{{ $registro->id }}</td>
                                        <td>{{ $registro->title }}</td>
                                        <td>{{ $registro->url }}</td>
                                        <td>
                                            <img src="{{ url("storage/{$registro->arquivos}") }}" style="width:50px; height:50px;" alt="{{ $registro->titulo }}">
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($registro->created_at)) }}</td>
                                        <td>
                                            <a href="{{ route('galerias.index', $registro->id)}}"><i class="ri-file-image-line"></i></a> 
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer clearfix">
                        <ul class="pagination pagination-sm no-margin pull-right">
                            <li><a href="#">&laquo;</a></li>
                            <li><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">&raquo;</a></li>
                        </ul>
                    </div>
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
    </section>
@endsection