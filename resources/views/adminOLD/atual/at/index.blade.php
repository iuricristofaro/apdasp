@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Administração Atual - At</h3>
              <div class="box-tools">
                <a href="{{ route('at.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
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
                            <th>Texto</th>
                            <th>Descrição</th>
                            <th>Url</th>
                            <th>Data</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($ats as $at)
                            <tr>
                                <td>
                                    {{ $at->id }}
                                </td>
                                <td>
                                    {{ $at->title }}
                                </td>
                                <td>
                                    {{ $at->text }}
                                </td>
                                <td>
                                    {!!  html_entity_decode(Str::substr($at->description, 3, 18)) !!}
                                    
                                </td>
                            
                                <td>
                                    {{ $at->url }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($at->created_at)) }}
                                </td>

                                <td>
                                    <a href="{{ route('at.show', $at->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('at.edit', $at->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $ats->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection