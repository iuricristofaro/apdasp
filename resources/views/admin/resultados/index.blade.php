@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Resultados</h3>
                <div class="box-tools">
                    <a href="{{ route('resultados.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm">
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
                            <th>Competição</th>
                            <th>Data</th>
                            <th>Mandante</th>
                            <th>Placar</th>
                            <th>Visitante</th>
                            <th>V/E/D</th>
                            <th>Status</th>
                            <th>Ações</th>
                            </tr>

                            @foreach($itens as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->competicao }}</td>
                                <td>{{ $item->data?->format('d/m/Y') }}</td>
                                <td>{{ $item->mandante }}</td>
                                <td>{{ $item->placar }}</td>
                                <td>{{ $item->visitante }}</td>
                                <td>{{ $item->resultado }}</td>
                                <td><span class="label {{ $item->ativo ? 'label-success' : 'label-default' }}">{{ $item->ativo ? 'Ativo' : 'Oculto' }}</span></td>
                                <td>
                                    <a href="{{ route('resultados.edit', $item->id) }}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                    |
                                    <form method="POST" action="{{ route('resultados.destroy', $item->id) }}" style="display:inline" onsubmit="return confirm('Remover este item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border:0;background:none;padding:0;color:#dd4b39"><i class="fa fa-fw fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $itens->links() }}
                    </div>
                </div>
        </div>
    </div>

</section>
@endsection
