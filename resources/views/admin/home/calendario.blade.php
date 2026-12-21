<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
           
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
                            <thead>
								<tr>
									<th>Data</th>
									<th>Evento</th>
									<th>Local</th>
									<th>Tipo</th>
									<th>Status</th>
									<th>Ações</th>
								</tr>
							</thead>
                            
                            @foreach ($itens as $item)
								<tr>
								<td>{{ $item->data?->format("d/m/Y") }} {{ $item->hora }}</td><td>{{ $item->titulo }}</td>
								<td>{{ $item->local }}</td><td>{{ \App\Models\AdminHome::CATEGORIAS[$item->categoria] ?? "-" }}</td>
								<td><span class="etq {{ $item->ativo ? '' : 'off' }}">{{ $item->ativo ? 'Ativo' : 'Oculto' }}</span></td>
								@include('admin.home._acoes')
								</tr>
							@endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{-- {{ $itens->links() }} --}}
                    </div>
                </div>
        </div>
    </div>
    
</section>