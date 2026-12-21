@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Torcida Arara</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $torcida->title }}
						</p>
						<p>
							{!!  html_entity_decode(Str::substr($torcida->description, 3)) !!}
						</p>
						<p>
							{{$torcida->url}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($torcida->created_at)) }}
						</p>
						<br>
						<p>
							<img src="{{ url("storage/{$torcida->cover}") }}" style="width:150px; height:150px;" alt="">
						</p>
						<form action="{{ route('torcida.destroy', $torcida->id) }}" method="POST" class="py-12">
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