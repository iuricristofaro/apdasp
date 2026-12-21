@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Galerias</h3>
              <div class="box-tools">
                <a href="{{ route('galerias.create', $imovel->id) }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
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
                            <th>Titulo</th>
                            <th>Descrição</th>
                            <th>Ordem</th>
                            <th>Data</th>
                            <th>Imagem</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($registros as $registro)
                                <tr>
                                    <td>
                                        {{ $registro->id }}
                                    </td>
                                    <td>
                                        {{ $registro->title }}
                                    </td>
                                    <td>
                                        {!!  html_entity_decode(Str::substr($registro->description, 3, 18)) !!}
                                        
                                    </td>
                                
                                    <td>
                                        {{ $registro->ordem }}
                                    </td>

                                    <td>
                                        {{ date('d/m/Y', strtotime($registro->created_at)) }}
                                    </td>

                                    <td>
                                        <img src="{{ asset($registro->imagem) }}" style="width:50px; height:50px;" alt="">
                                    </td>
                                    <td>
                                        {{-- <a href="{{ route('galerias.index', $registro->id)}}">
                                            <i class="fa fa-fw fa-picture-o"></i>
                                        </a> --}}
                                        {{-- <a href="{{ route('galerias.editar', $registro->id)}}">
                                            <i class="fa fa-fw fa-picture-o"></i>
                                        </a> --}}
                                    </td>
                                </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $registros->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection