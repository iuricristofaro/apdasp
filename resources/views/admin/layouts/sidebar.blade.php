<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard.index') }}" class="brand-link">
        <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" cls />
        <span class="brand-text fw-light">Sistema</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard.index') }}" class="nav-link">
                    <i class="nav-icon bi bi-speedometer"></i>
                    <p>Dashboard</p>
                    </a>
                </li>
                {{--  --}}
                @php $secaoAtual = request()->route('secao'); @endphp

                <li class="nav-item {{ request()->routeIs('admin.home.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.home.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-house-fill"></i>
                        <p>Home <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @foreach ([
                            'slider' => 'Slider',
                            'noticias' => 'Últimas notícias',
                            'calendario' => 'Calendário de eventos',
                            'servicos' => 'Serviços',
                            'parceiros' => 'Parceiros',
                        ] as $chave => $nome)
                            <li class="nav-item">
                                <a href="{{ route('admin.home.index', $chave) }}"
                                class="nav-link {{ $secaoAtual === $chave ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>{{ $nome }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
				{{--  --}}
				<li class="nav-item {{ request()->routeIs('admin.quem-somos.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.quem-somos.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-building"></i>
                        <p>
                            Associação
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.quemsomos.index') }}"
                            class="nav-link {{ request()->routeIs('admin.quemsomos.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Quem somos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.historia.index') }}"
                            class="nav-link {{ request()->routeIs('admin.historia.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Nossa história</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.diretoria.index') }}"
                            class="nav-link {{ request()->routeIs('admin.diretoria.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Diretoria</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.estatuto.index') }}"
                            class="nav-link {{ request()->routeIs('admin.estatuto.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Estatuto</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.transparencia.index') }}"
                            class="nav-link {{ request()->routeIs('admin.transparencia.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Transparência</p>
                            </a>
                        </li>
                        {{-- Adicione aqui as outras páginas quando o admin delas existir --}}
                    </ul>
                </li>
				<li class="nav-item {{ request()->routeIs('admin.social.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.social.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Social <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.social.parceiros.index') }}"
                            class="nav-link {{ request()->routeIs('admin.social.parceiros.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Parceiros</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.social.cultura.index') }}"
                            class="nav-link {{ request()->routeIs('admin.social.cultura.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Cultura e lazer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.social.acoes.index') }}"
                            class="nav-link {{ request()->routeIs('admin.social.acoes.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Ações sociais</p>
                            </a>
                        </li>
                    </ul>
                    <li class="nav-item {{ request()->routeIs('admin.multimidia.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.multimidia.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-play-btn"></i>
                            <p>Multimídia <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.multimidia.videos.index') }}"
                                class="nav-link {{ request()->routeIs('admin.multimidia.videos.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Vídeos em Libras</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.multimidia.imprensa.index') }}"
                                class="nav-link {{ request()->routeIs('admin.multimidia.imprensa.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Imprensa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.multimidia.fotos.index') }}"
                                class="nav-link {{ request()->routeIs('admin.multimidia.fotos.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Galeria de fotos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.multimidia.noticias.index') }}"
                                class="nav-link {{ request()->routeIs('admin.multimidia.noticias.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Notícias</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.servicos.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.servicos.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-briefcase"></i>
                            <p>
                                Serviços
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.servicos.apoio.index') }}"
                                class="nav-link {{ request()->routeIs('admin.servicos.apoio.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Orientação e apoio</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.servicos.oficinas.index') }}"
                                class="nav-link {{ request()->routeIs('admin.servicos.oficinas.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Cursos e oficinas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.servicos.interprete.index') }}"
                                class="nav-link {{ request()->routeIs('admin.servicos.interprete.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Intérprete de Libras</p>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('admin.futebol.*') ? 'menu-open' : '' }}">
                                <a href="#" class="nav-link {{ request()->routeIs('admin.futebol.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-trophy"></i>
                                    <p>Futebol <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.futebol.tabela.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.futebol.tabela.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>Tabela de classificação</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.futebol.elenco.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.futebol.elenco.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>Elenco</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.futebol.jogos.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.futebol.jogos.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>Jogos e resultados</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.futebol.categorias.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.futebol.categorias.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>Categorias</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.futebol.midias.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.futebol.midias.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>Fotos e vídeos</p>
                                        </a>
                                    </li>
                                </ul>
                                 <li class="nav-item">
                                    <a href="{{ route('admin.calendario-eventos.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.calendario-eventos.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-calendar-event"></i>
                                        <p>Calendário de eventos</p>
                                    </a>
                                </li>
                                    <li class="nav-item">
                                    <a href="{{ route('admin.contato.mensagens.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.contato.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-chat-dots"></i>
                                        <p>Fale conosco</p>
                                    </a>
                                </li>
                            </li>
                            {{-- novos itens de Serviços entram aqui, dentro deste <ul> --}}
                        </ul>
                    </li>
                </li>
                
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