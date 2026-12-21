@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Lista de Papéis para {{$usuario->name}}</h3>
			  <br>
              	<div class="box-body">
					<form action="{{route('usuarios.papel.store',$usuario->id)}}" method="post">
						{{ csrf_field() }}
						<div class="input-field">
							<select name="papel_id">
								@foreach($papel as $valor)
								<option value="{{$valor->id}}">{{$valor->name}}</option>
								@endforeach
							</select>
						</div>
						<br>
							<button class="btn btn-primary">Adicionar</button>
					</form>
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
                            <th>Permissão</th>
                            <th>Descrição</th>
                            <th>Data</th>
                            <th>Ações</th>
                            </tr>
                            
                           @foreach($usuario->papeis as $papel)
                            <tr>
                                <td>
                                    {{ $papel->id }}
                                </td>
                                <td>
                                    {{ $papel->name }}
                                </td>
                                <td>
                                   {{ $papel->label }} 
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($papel->created_at)) }}
                                </td>

                                <td>
                                    <form action="{{route('usuarios.papel.destroy',[$usuario->id,$papel->id])}}" method="post">
									{{ method_field('DELETE') }}
									{{ csrf_field() }}
									<button title="Deletar" class="btn red"><i class="fa fa-fw fa-trash"></i></button>
							</form>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{-- {{ $registros->links() }} --}}
                    </div>
                </div>
        </div>
    </div>
    
</section>

@endsection
