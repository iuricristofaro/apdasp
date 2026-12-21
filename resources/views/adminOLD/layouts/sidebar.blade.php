<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('home.index') }}" class="brand-link">
        <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" cls />
        <span class="brand-text fw-light">Sistema</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('home.index') }}" class="nav-link">
                    <i class="nav-icon bi bi-speedometer"></i>
                    <p>Dashboard</p>
                    </a>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Home
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('slider.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i> <p> Slider</p></a></li>
							<li><a href="{{ route('blog.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i> <p> Blog</p></a></li>
							<li><a href="{{ route('service.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i> <p> Servços</p></a></li>
							<li><a href="{{ route('parceira.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i> <p> Parceira</p></a></li>
                            </a>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Associação
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('infra.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i> <p> Infraestrutura</p></a></li>
							<li><a href="{{route('inf.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Infraestrutura - Inf </p></a></li>
							<li><a href="{{route('memoria.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Memoria </p></a></li>
							<li><a href="{{route('me.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Memoria - Me</p></a></li>
							<li><a href="{{route('atual.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Administração Atual</p></a></li>
							<li><a href="{{route('at.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Administração Atual - At</p></a></li>
							<li><a href="{{route('historia.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Historia</p></a></li>
							<li><a href="{{route('historia.hi.index')}}"><i class="nav-icon bi bi-circle"></i> <p> Equipe</p></a></li>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Esporte
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('horarios.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Horários </p></a></li>
							<li><a href="{{ route('cultural.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Cultural</p></a></li>
							<li><a href="{{ route('lazer.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Lazer e Recreação</p></a></li>
							<li><a href="{{ route('olimpicos.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Olimpicos</p></a></li>
							<li><a href="{{ route('natacao.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Natação</p></a></li>
							<li><a href="{{ route('basquete.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Basquete</p></a></li>
							<li><a href="{{ route('futebol.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Futebol</p></a></li>
							<li><a href="{{ route('amandor.index') }}"><i class="nav-icon bi bi-circle"></i> <p>  Amandores</p></a></li>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Social
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('eventos.index') }}"><i class="nav-icon bi bi-circle"></i> <p>Eventos</p></a></li>
		          			<li><a href="{{ route('atividades.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Atividades</p></a></li>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Social
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('eventos.index') }}"><i class="nav-icon bi bi-circle"></i> <p>Eventos</p></a></li>
		          			<li><a href="{{ route('atividades.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Atividades</p></a></li>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Multimidia
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
							<li><a href="{{ route('fotos.index') }}"><i class="nav-icon bi bi-circle"></i> <p>Galeria das Fotos</p></a></li>
							<li><a href="{{ route('virtual.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Tour Virtual</p></a></li>
							<li><a href="{{ route('downloads.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Downloads</p></a></li>
							<li><a href="{{ route('videos.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Videos</p></a></li>
                        </li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Serviços
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li><a href="{{ route('pilates.index') }}"><i class="nav-icon bi bi-circle"></i><p>Pilates</p></a></li>
						<li><a href="{{ route('arara.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Lojas Arara</p></a></li>
						<li><a href="{{ route('idioma.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Escola de Idioma</p></a></li>
						<li><a href="{{ route('ginastica.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Academia de Ginastica</p></a></li>
						<li><a href="{{ route('secretaria.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Secretaria</p></a></li>
						<li><a href="{{ route('estacionamento.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Estacionamento</p></a></li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Futebol
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li><a href="{{ route('profissonal.index') }}"><i class="nav-icon bi bi-circle"></i><p>Profissional</p></a></li>
						<li><a href="{{ route('base.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Categorias de base</p></a></li>
						<li><a href="{{ route('ffm.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Futebol Fem e Masc</p></a></li>
						<li><a href="{{ route('conquistas.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Conquistas</p></a></li>
						<li><a href="{{ route('idolos.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Idolos</p></a></li>
						<li><a href="{{ route('torcida.index') }}"><i class="nav-icon bi bi-circle"></i> <p> Torcida Arara</p></a></li>
                    </ul>
                </li>
				<li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Calenadario
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li><a href="{{route('calenadario.index')}}"><i class="nav-icon bi bi-circle"></i> <p>Calenadario</p></a></li>
                    </ul>
                </li>
                {{-- <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                       Posts
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('posts.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i>
                            <p>Listando Posts</p>
                            </a>
                        </li>
                    </ul>
                </li> --}}
                @can('manage_users')
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-box-seam-fill"></i>
                    <p>
                        Usuarios
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i>
                            <p>Listando Usuários</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i>
                            <p>info Box</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                
                @can('admin')
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-box-seam-fill"></i>
                            <p>
                                Controle de Acesso
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('permissions.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Permissião</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('roles.index')}}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Roles</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan
                
            </ul>
        </nav>
    </div>
</aside>