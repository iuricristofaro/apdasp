<div class="app-content-header">
  	<!--begin::Container-->
  	<div class="container-fluid">
		<!--begin::Row-->
		<div class="row">
			<div class="col-sm-6">
				<h3 class="mb-0">{{ $titulo ?? 'Dashboard' }}</h3>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-end">
					@if(isset($caminhos))
						@foreach ($caminhos as $caminho)
							@if($caminho['url'])
								<li class="breadcrumb-item"><a href="{{ $caminho['url'] }}"><i class="fa fa-dashboard"></i>{{ $caminho['titulo'] }}</a></li>
								{{-- <li class="active">Dashboard</li> --}}
							@else
								<li class="breadcrumb-item active" aria-current="page"><i class="fa fa-dashboard"></i>Dashboard</li>
							@endif
						@endforeach
					@endif
				</ol>
			</div>
		</div>
		<!--end::Row-->
  	</div>
  	<!--end::Container-->
</div>