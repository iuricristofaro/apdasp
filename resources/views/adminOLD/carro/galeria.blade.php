@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Galeria das Fotos
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="#">Galeria de imagens</a></li>
            <li class="active">Ver Todos de Galeria de imagens</li>
        </ol>
    </section>
        <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="user-bottom">
                    <a href="{{route('galeria.create', $carro)}}" class="btn btn-primary"><i class="fa fa-user-plus"></i> Adicionar</a>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Galeria das Fotos</h3>
                    </div>
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Imagem</th>
                                    <th>Título</th>
                                    <th>Descrição</th>
                                    <th>Ordem</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($registros as $registro)
                                    <tr>
                                        <td><img width="50" class="materialboxed" src="{{ $registro->url }}"></td>

                                        <td>{{ $registro->titulo ? $registro->titulo : '---' }}</td>
                                        <td>{{ $registro->descricao ? $registro->descricao : '---' }}</td>
                                        <td>{{ $registro->ordem }}</td>


                                        <td>
                                            <form action="{{route('galeria.delete',$registro)}}" method="post">
                                               
                                                <a title="Editar" class="btn orange" href="{{route('galeria.edit',$registro)}}"><i class="fa fa-edit"></i></a>

                                                    {{ method_field('DELETE') }}
                                                    {{ csrf_field() }}
                                                    <button title="Deletar" class="btn orange"><i class="ri-delete-bin-6-line"></i></button>
                                                
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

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