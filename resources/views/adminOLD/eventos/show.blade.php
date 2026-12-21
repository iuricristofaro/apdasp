@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Eventos</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $evento->title }}
						</p>
						<p>
							{!!  html_entity_decode(Str::substr($evento->description, 3)) !!}
						</p>
						<p>
							{{$evento->url}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($evento->created_at)) }}
						</p>
						<br>
						<p>
							<img src="{{ url("storage/{$evento->cover}") }}" style="width:150px; height:150px;" alt="">
						</p>
						<form action="{{ route('eventos.destroy', $evento->id) }}" method="POST" class="py-12">
							@method('DELETE')
							@csrf
							<button type="submit" class="btn btn-block btn-danger">Apagar</button>
						</form>
				</div>
			</div>
		</div>
		
    </div>
</section>

@endsection