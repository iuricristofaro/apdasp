@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do downloads</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $downloads->title }}
						</p>
						<p>
							{!!  html_entity_decode(Str::substr($downloads->description, 3)) !!}
						</p>
						<p>
							{{$downloads->url}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($downloads->created_at)) }}
						</p>
						<br>
						<form action="{{ route('downloads.destroy', $downloads->id) }}" method="POST" class="py-12">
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