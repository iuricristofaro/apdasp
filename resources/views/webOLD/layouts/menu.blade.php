<!-- TOP NAV -->
<div class="top-nav" id="home">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-auto">
                <p> <i class='bx bxs-envelope'></i> contato@apdasp.com</p>
                {{-- <p> <i class='bx bxs-phone-call'></i> 123 456-7890</p> --}}
            </div>
            <div class="col-auto social-icons">
                <a href="#"><i class='bx bxl-facebook'></i></a>
                <a href="#"><i class='bx bxl-instagram'></i></a>
            </div>
        </div>
    </div>
</div>
<br>

<header id="nav-menu" aria-label="navigation bar">
    <div class="menu-container">
        <div class="nav-start">
            <a class="logo" href="/">
            <img src="{{ asset('assets/web/img/apdasp.jpeg') }}" width="80" height="80" alt="Inc Logo" />
            </a>
            <p>ASSOCIAÇÃO PAULISTA DESPORTIVA CULTURAL, <br>
                 LAZER E RECREAÇÃO DE DEFICIENTES AUDITIVOS <br>
                FUNDADA EM 04/09/1993
            </p>
        </div>
        <nav class="menu">
                <ul class="menu-bar">		          	
                    <li>
                        <li><a class="nav-link-menu" href="/">Home</a></li>
                        <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown1" aria-haspopup="true" aria-expanded="false" aria-label="associacao">
                            Associação
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown1" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.infra.index') }}">Infraestrutura</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.memoria.index') }}">Memoria</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.atual.index') }}">Administração Atual</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.historia.index') }}">Historia</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                    <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown2" aria-haspopup="true" aria-expanded="false" aria-label="esporte">
                            Esporte
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown2" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.horarios.index') }}">Horarios</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.cultural.index') }}">Cultural</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{  route('web.lazer.index') }}">Lazer e Recreacao</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.olimpicos.index') }}">Olimpicos</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.natacao.index') }}">Natação</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.basquete.index') }}">Basquete</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.futebol.index') }}">Futebol</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.amandores.index') }}">Amandores</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                    <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown3" aria-haspopup="true" aria-expanded="false" aria-label="social">
                            Social
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown3" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.eventos.index') }}">Eventos</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.atividades.index') }}">Atividades</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                    <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown4" aria-haspopup="true" aria-expanded="false" aria-label="multimidia">
                            Multimidia
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown4" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.galeria.index') }}">Galeria das Fotos</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.virtual.index') }}">Tour Virtual</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.downloads.index') }}">Downloads</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.videos.index') }}">Videos</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                    <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown5" aria-haspopup="true" aria-expanded="false" aria-label="servicos">
                            Serviços
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown5" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.pilates.index') }}">Pilates</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="#illustrations">Lojas Arara</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.idioma.index') }}">Escola de Idioma</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.ginastica.index') }}">Academia de Ginastica</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.secretaria.index') }}">Secretaria</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.estacionamento.index') }}">Estacionamento</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                    <li>
                        <button class="nav-link-menu dropdown-btn" data-dropdown="dropdown6" aria-haspopup="true" aria-expanded="false" aria-label="futebol">
                            Fetubol
                            <i class="bx bx-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="dropdown6" class="dropdown">
                            <ul role="menu">
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.profissional.index') }}">Profissional</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.base.index') }}">Categorias de Base</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.ffm.index') }}">Futebol Fem e Masc</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.conquista.index') }}">Conquistas</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.idolos.index') }}">Idolos</a>
                                </li>
                                <li role="menuitem">
                                    <a class="dropdown-link" href="{{ route('web.torcida.index') }}">Torcida Arara</a>
                                </li>
                            </ul>
                            
                        </div>
                    </li>
                        
                        <li><a class="nav-link-menu" href="{{ route('web.calendario.index') }}">Calendário de Eventos</a></li>
                        <li><a class="nav-link-menu" href="{{ route('contato') }}">Fale Conosco</a></li>
                </ul>
            </nav>
        <button id="hamburger" aria-label="hamburger" aria-haspopup="true" aria-expanded="false">
            <i class="bx bx-menu" aria-hidden="true"></i>
            </button>
    </div>
</header>