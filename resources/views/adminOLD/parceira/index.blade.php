@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Parceira</h3>
              <div class="box-tools">
                <a href="{{ route('parceira.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
                <div class="col-md-3 col-sm-4"><i class="fa fa-fw fa-plus"></i></div>
            </a>
              </div>
            </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                            <th>#</th>
                            <th>Titulo</th>
                            <th>Data</th>
                            <th>Imagem</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($parceiras as $parceira)
                            <tr>
                                <td>
                                    {{ $parceira->id }}
                                </td>
                                <td>
                                    {{ $parceira->title }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($parceira->created_at)) }}
                                </td>

                                <td>
                                    <img src="{{ url("storage/{$parceira->cover}") }}" style="width:50px; height:50px;" alt="">
                                </td>
                                <td>
                                    <a href="{{ route('parceira.show', $parceira->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('parceira.edit', $parceira->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $parceiras->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection