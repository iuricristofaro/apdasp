@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Lista de Usuários</h3>
              {{-- <div class="box-tools">
                <a href="{{ route('torcida.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
                	<div class="col-md-3 col-sm-4"><i class="fa fa-fw fa-plus"></i></div>
            	</a>
              </div> --}}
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
                            <th>E-Mail</th>
                            <th>Data</th>
                            <th>Ações</th>
                            </tr>
                            
                           @foreach($usuarios as $usuario)
                            <tr>
                                <td>
                                    {{ $usuario->id }}
                                </td>
                                <td>
                                    {{ $usuario->name }}
                                </td>
                                <td>
                                    {{ $usuario->email }}
                                    
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($usuario->created_at)) }}
                                </td>

                                <td>
                                    <a href="{{route('usuarios.papel',$usuario->id)}}">
                                        <i class="fa fa-fw fa-lock"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{-- {{ $usuarios->links() }} --}}
                    </div>
                </div>
        </div>
    </div>
    
</section>

@endsection
