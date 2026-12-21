@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Galeria das Fotos
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="{{ route('imagens.index') }}">Galeria das Fotos</a></li>
            <li class="active">Ver Todos de Galeria das Fotos</li>
        </ol>
    </section>
        <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="user-bottom">
                    <a href="{{ route('imagens.create') }}" class="btn btn-primary"><i class="fa fa-user-plus"></i> Cliente</a>
                    <a href="{{ route('imagens.excluidas') }}" class="btn btn-primary"><i class="ri-delete-bin-line"></i> Excluídas</a>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Galeria das Fotos</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Título</th>
                                    <th>Descrição</th>
                                    <th>Imagem</th>
                                    <th>Data</th>
                                    <th>Ações</th> 
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($registros as $registro)
                                    <tr>
                                        <td>{{ $registro->id }}</td>
                                        <td>{{ $registro->titulo }}</td>
                                        <td>{{ $registro->descricao }}</td>
                                        <td>
                                            <img width="50" src="{{$registro->galeriaUrl()}}" alt="{{$registro->titulo}}">
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($registro->created_at)) }}</td>
                                        <td>
                                            {{-- <a href="{{ route('users.show', $user->id)}}"><i class="fa fa-binoculars"></i></a> | --}}
                                            <a href="{{ route('imagens.edit', $registro->id)}}" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>

                                            
                                            <form action="{{route('imagens.destroy',$registro->id)}}" method="post">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button class="btn btn-info btn-xs"><i class="ri-delete-bin-6-line"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                    {{-- <div class="box-footer clearfix">
                        <ul class="pagination pagination-sm no-margin pull-right">
                            <li><a href="#">&laquo;</a></li>
                            <li><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">&raquo;</a></li>
                        </ul>
                    </div> --}}

                    <div align="center" class="row fixed-top">
                        {{ $registros->links() }}
                    </div>
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
    </section>
@endsection