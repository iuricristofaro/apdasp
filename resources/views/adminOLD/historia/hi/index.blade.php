@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Equipe</h3>
              <div class="box-tools">
                <a href="{{ route('historia.hi.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
                    <div class="col-md-3 col-sm-4"><i class="fa fa-fw fa-plus"></i></div>
                </a>
              </div>
            </div>
                <!-- /.box-header -->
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

                    @if(Session()->exists('message') )
                        <div class="btn btn-block btn-success hide-msg" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                            {!! Session::get('message') !!}
                        </div>
                    @endif
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                            <th>#</th>
                            <th>Nome Completo</th>
                            <th>Facebook</th>
                            <th>Instagram</th>
                            <th>Youtube</th>
                            <th>Carga</th>
                            <th>Data</th>
                            <th>Imagem</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($teans as $team)
                            <tr>
                                <td>
                                    {{ $team->id }}
                                </td>
                                <td>
                                    {{ $team->name }}
                                </td>
                                <td>
                                    {{ $team->fb }}
                                    
                                </td>
                            
                                <td>
                                    {{ $team->instagram }}
                                </td>
                                <td>
                                    {{ $team->youtube }}
                                </td>
                                <td>
                                    {{ $team->carga }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($team->created_at)) }}
                                </td>

                                <td>
                                    <img src="{{ url("storage/{$team->cover}") }}" style="width:50px; height:50px;" alt="">
                                </td>
                                <td>
                                    <a href="{{ route('historia.hi.show', $team->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('historia.hi.edit', $team->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $teans->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection