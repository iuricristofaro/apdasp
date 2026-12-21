@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Historia - Equipe</h3>
				</div>
				<div class="box-body">
						<p>
							{{ $team->title }}
						</p>
                        <p>
							{{ $team->fb }}
						</p>
                        <p>
							{{ $team->instagram }}
						</p>
                        <p>
							{{ $team->youtube }}
						</p>
						<p>
							{{$team->carga}}
						</p>
						<p>
							{{ date('d/m/Y', strtotime($team->created_at)) }}
						</p>
						<br>
						<p>
							<img src="{{ url("storage/{$team->cover}") }}" style="width:150px; height:150px;" alt="">
						</p>
						<form action="{{ route('historia.hi.destroy', $team->id) }}" method="POST" class="py-12">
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