  <header class="main-header">
    <!-- Logo -->
    <a href="index2.html" class="logo">
      
      <span class="logo-mini">APDASP</span>
      
      <span class="logo-lg">APDASP</span>
    </a>
    
    <nav class="navbar navbar-static-top">
		<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
			<span class="sr-only">Toggle navigation</span>
		</a>

		<div class="navbar-custom-menu">
			<ul class="nav navbar-nav">
			
			<li class="dropdown user user-menu">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					{{-- <img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image"> --}}

					@if( auth()->user()->image != '' && file_exists(public_path('storage/'.auth()->user()->image)) )
							<img src="{{url('storage/'.auth()->user()->image)}}" alt="" class="user-image img-bordered-sm">
						@else
							<img src="{{asset('assets/admin/imgens/no-image.png')}}" alt="" class="user-image img-bordered-sm">
						@endif
					<span class="hidden-xs">{{auth()->user()->name}}</span>
					</a>
					<ul class="dropdown-menu">
					<!-- User image -->
					<li class="user-header">
						{{-- <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image"> --}}
						@if( auth()->user()->image != '' && file_exists(public_path('storage/'.auth()->user()->image)) )
							<img src="{{url('storage/'.auth()->user()->image)}}" alt="" class="user-image img-bordered-sm">
						@else
							<img src="{{asset('assets/admin/imgens/no-image.png')}}" alt="" class="user-image img-bordered-sm">
						@endif

						<p>
						{{auth()->user()->name}}
						</p>
					</li>
					<!-- Menu Body -->
					<li class="user-body">
						{{-- <div class="row">
						<div class="col-xs-4 text-center">
							<a href="#">Followers</a>
						</div>
						<div class="col-xs-4 text-center">
							<a href="#">Sales</a>
						</div>
						<div class="col-xs-4 text-center">
							<a href="#">Friends</a>
						</div>
						</div> --}}
						<!-- /.row -->
					</li>
					<!-- Menu Footer-->
					<li class="user-footer">
						<div class="pull-left">
						<a href="{{ route('perfil.index') }}" class="btn btn-default btn-flat">Perfil</a>
						</div>
						<div class="pull-right">
							<form method="POST" action="{{ route('logout') }}">
							@csrf

							<a href="route('logout')"
									onclick="event.preventDefault();
												this.closest('form').submit();" class="btn btn-default btn-flat">Sair</a>
						</form>
						
						</div>
					</li>
					</ul>
				</li>
			<li>
				<a href="#" data-toggle="control-sidebar"></a>
			</li>
			</ul>
		</div>
    </nav>
  </header>