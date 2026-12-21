@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Serviços</h3>
              <div class="box-tools">
                <a href="{{ route('service.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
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
                            <th>Descrição</th>
                            <th>Url</th>
                            <th>Data</th>
                            <th>Imagem</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($services as $service)
                            <tr>
                                <td>
                                    {{ $service->id }}
                                </td>
                                <td>
                                    {{ $service->title }}
                                </td>
                                <td>
                                    {!!  html_entity_decode(Str::substr($service->description, 3, 18)) !!}
                                    
                                </td>
                            
                                <td>
                                    {{ $service->url }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($service->created_at)) }}
                                </td>

                                <td>
                                    <img src="{{ url("storage/{$service->cover}") }}" style="width:50px; height:50px;" alt="">
                                </td>
                                <td>
                                    <a href="{{ route('service.show', $service->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('service.edit', $service->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $services->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection