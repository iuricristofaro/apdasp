@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Infraestrutura - Inf</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $inf->title }}
						</p>
						<p>
							{{ $inf->text }}
						</p>
						<p>
							{!!  html_entity_decode(Str::substr($inf->description, 3)) !!}
						</p>
						<p>
							{{$inf->url}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($inf->created_at)) }}
						</p>
						<br>
						<form action="{{ route('inf.destroy', $inf->id) }}" method="POST" class="py-12">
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