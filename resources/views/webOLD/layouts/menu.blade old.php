<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand d-flex" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Associação
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{route('web.infra.index')}}">Infraestrutura</a></li>
                    <li><a class="dropdown-item" href="{{route('web.memoria.index')}}">Memoria</a></li>
                    <li><a class="dropdown-item" href="{{route('web.atual.index')}}">Administração Atual</a></li>
                    <li><a class="dropdown-item" href="{{route('web.historia.index')}}">Historia</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Esporte
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{route('web.horarios.index')}}">Horarios</a></li>
                    <li><a class="dropdown-item" href="{{route('web.cultural.index')}}">Cultural</a></li>
                    <li><a class="dropdown-item" href="{{route('web.lazer.index')}}">Lazer e Recreacao</a></li>
                    <li><a class="dropdown-item" href="{{route('web.olimpicos.index')}}">Olimpicos</a></li>
                    <li><a class="dropdown-item" href="{{route('web.natacao.index')}}">Natação</a></li>
                    <li><a class="dropdown-item" href="{{route('web.basquete.index')}}">Basquete</a></li>
                    <li><a class="dropdown-item" href="{{route('web.futebol.index')}}">Futebol</a></li>
                    <li><a class="dropdown-item" href="{{route('web.amandores.index')}}">Amandores</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Social
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{route('web.eventos.index')}}">Eventos</a></li>
                    <li><a class="dropdown-item" href="{{route('web.atividades.index')}}">Atividades</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Multimidia
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{route('web.galeria.index')}}">Galeria de Fotos</a></li>
                    {{-- <li><a class="dropdown-item" href="{{route('web.atividades.index')}}">Atividades</a></li> --}}
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Serviços
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    {{-- <li><a class="dropdown-item" href="{{route('web.eventos.index')}}">Eventos</a></li>
                    <li><a class="dropdown-item" href="{{route('web.atividades.index')}}">Atividades</a></li> --}}
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Futebol
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    {{-- <li><a class="dropdown-item" href="{{route('web.eventos.index')}}">Eventos</a></li>
                    <li><a class="dropdown-item" href="{{route('web.atividades.index')}}">Atividades</a></li> --}}
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link">Calenadario</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link">Contato</a>
                </li>
            </ul>
        </div>
    </div>
</nav>