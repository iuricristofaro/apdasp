@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Infraestrutura - Inf</h3>
              <div class="box-tools">
                <a href="{{ route('inf.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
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
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($infs as $inf)
                            <tr>
                                <td>
                                    {{ $inf->id }}
                                </td>
                                <td>
                                    {{ $inf->title }}
                                </td>
                                <td>
                                    {!!  html_entity_decode(Str::substr($inf->description, 3, 18)) !!}
                                    
                                </td>
                            
                                <td>
                                    {{ $inf->url }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($inf->created_at)) }}
                                </td>
                                <td>
                                    <a href="{{ route('inf.show', $inf->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('inf.edit', $inf->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $infs->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>

@endsection