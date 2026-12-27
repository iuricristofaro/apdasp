@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
	<div class="row g-3">
		<div class="col-md-3">
			<div class="card">
				<div class="card-body text-center">
					<div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 96px; height: 96px; font-size: 2rem" aria-hidden="true">
						@if(Auth::user()->image)
							<img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Foto de Perfil" class="rounded-circle" style="width: 96px; height: 96px;">
						@else
							<i class="bi bi-person-circle"></i>
						@endif
					</div>
					<h3 class="h5 mb-0">{{ Auth::user()->name }}</h3>
					<p class="text-secondary mb-3">{{ Auth::user()->carga }}</p>
				
				</div>
			</div>
		</div>

		<div class="col-md-9">
			<div class="tab-content">
				<div class="tab-pane fade show active" id="account" role="tabpanel">
					<div class="card">
						<div class="card-header">
						<h3 class="card-title">Meus Dados</h3>
						</div>
						<div class="card-body">
							<div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
								<div class="feature col"> 
									<h4>Nome Completo:</h4>
									<p class="text-muted">{{ Auth::user()->name }}</p>
									<h4>Email:</h4>
									<p class="text-muted">{{ Auth::user()->email }}</p>
									<h4>CPF:</h4>
									<p>{{ Auth::user()->document}}</p>
									<h4>Profissional</h4>
									<p>{{ Auth::user()->carga}}</p>
								</div>
								<div class="feature col">
									<h4>Gênro:</h4>
									<p>{{ Auth::user()->genreTranslated() }}</p>
									<h4>Estado Civil:</h4>
									<p>{{ Auth::user()->civilStatusTranslated() }}</p>
								</div>
								<div class="feature col">
									<h4>Cidade:</h4>
									<p>{{ Auth::user()->city }}</p>
									<h4>Telefone:</h4>
									<p>{{ Auth::user()->telephone }}</p>
									<h4>Celular:</h4>
									<p>{{ Auth::user()->mobile }}</p>
								</div>
								<div class="feature col">
									<h4>Data de Nascimento:</h4>
									<p>{{ Auth::user()->date_of_birth }}</p>
									<h4>Cep:</h4>
									<p>{{ Auth::user()->cep }}</p>
								</div>
								<div class="feature col">
									<h4>Rua:</h4>
									<p>{{ Auth::user()->street }}</p>
									<h4>Bairro:</h4>
									<p>{{ Auth::user()->street }}</p>
									<h4>Número:</h4>
									<p>{{ Auth::user()->number }}</p>
								</div>
								<div class="feature col">
									<h4>Complemento:</h4>
									<p>{{ Auth::user()->complement }}</p>
									<h4>Estado:</h4>
									<p>{{ Auth::user()->state }}</p>
								</div>
								
							</div>
							
							
						</div>
						<div class="card-footer">
							<a href="{{ route('admin.profiles.edit', Auth::user()->id) }}" class="btn btn-primary">Editar Perfil</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection


