@extends('admin.layouts.app')

@section('content')



<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Administração Atual</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $at->title }}
						</p>
            <p>
							{{ $at->text }}
						</p>
						<p>
							{!!  html_entity_decode(Str::substr($at->description, 3)) !!}
						</p>
						<p>
							{{$at->url}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($at->created_at)) }}
						</p>
						<br>
						<form action="{{ route('at.destroy', $at->id) }}" method="POST" class="py-12">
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