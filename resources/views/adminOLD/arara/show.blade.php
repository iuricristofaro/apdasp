@extends('admin.layouts.app')


@section('content')

<section class="content">
    <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-header with-border">
				<h3 class="box-title">Listagem do Lojas Arara</h3>
				</div>
				<div class="box-body">
					<p>
						{{ $arara->title }}
					</p>
					<p>
						{!!  html_entity_decode(Str::substr($arara->description, 3)) !!}
					</p>
					<p>
						{{$arara->url}}
					</p>
					<p>
						{{ date('d/m/Y', strtotime($arara->created_at)) }}
					</p>
					<br>
					<p>
						<img src="{{ url("storage/{$arara->cover}") }}" style="width:150px; height:150px;" alt="">
					</p>
					<form action="{{ route('arara.destroy', $arara->id) }}" method="POST" class="py-12">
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