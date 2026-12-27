@php
    $secaoAtual = request()->route('secao');
    $secoes = \App\Models\AdminHome::SECOES;

    // Cada item: route, texto e uma de: match (padrão de rota) ou secao (seção da Home)
    $grupos = [
        ['titulo' => 'Home', 'icone' => 'bi-house-fill', 'itens' => [
            ['route' => 'admin.home.index', 'params' => 'slider',     'secao' => 'slider',     'texto' => 'Slider'],
            ['route' => 'admin.home.index', 'params' => 'noticias',   'secao' => 'noticias',   'texto' => 'Últimas notícias'],
            ['route' => 'admin.home.index', 'params' => 'calendario', 'secao' => 'calendario', 'texto' => 'Calendário de eventos'],
            ['route' => 'admin.home.index', 'params' => 'servicos',   'secao' => 'servicos',   'texto' => 'Serviços'],
            ['route' => 'admin.home.index', 'params' => 'parceiros',  'secao' => 'parceiros',  'texto' => 'Parceiros'],
        ]],
        ['titulo' => 'Esporte', 'icone' => 'bi-bicycle', 'itens' => [
            ['route' => 'admin.esporte.modalidades.index', 'match' => 'admin.esporte.modalidades.*', 'texto' => 'Modalidades'],
            ['route' => 'admin.esporte.atletas.index', 'match' => 'admin.esporte.atletas.*', 'texto' => 'Atletas'],
            ['route' => 'admin.esporte.campeonatos.index', 'match' => 'admin.esporte.campeonatos.*', 'texto' => 'Campeonatos'],
            ['route' => 'admin.esporte.resultados.index', 'match' => 'admin.esporte.resultados.*', 'texto' => 'Resultados'],
        ]],
        ['titulo' => 'Associação', 'icone' => 'bi-building', 'itens' => [
            ['route' => 'admin.quemsomos.index',      'match' => 'admin.quemsomos.*',      'texto' => 'Quem somos'],
            ['route' => 'admin.historia.index',       'match' => 'admin.historia.*',       'texto' => 'Nossa história'],
            ['route' => 'admin.diretoria.index',      'match' => 'admin.diretoria.*',      'texto' => 'Diretoria'],
            ['route' => 'admin.estatuto.index',       'match' => 'admin.estatuto.*',       'texto' => 'Estatuto'],
            ['route' => 'admin.transparencia.index',  'match' => 'admin.transparencia.*',  'texto' => 'Transparência'],
        ]],
        ['titulo' => 'Social', 'icone' => 'bi-people', 'itens' => [
            ['route' => 'admin.social.parceiros.index', 'match' => 'admin.social.parceiros.*', 'texto' => 'Parceiros'],
            ['route' => 'admin.social.cultura.index',   'match' => 'admin.social.cultura.*',   'texto' => 'Cultura e lazer'],
            ['route' => 'admin.social.acoes.index',     'match' => 'admin.social.acoes.*',     'texto' => 'Ações sociais'],
        ]],
        ['titulo' => 'Multimídia', 'icone' => 'bi-play-btn', 'itens' => [
            ['route' => 'admin.multimidia.videos.index',   'match' => 'admin.multimidia.videos.*',   'texto' => 'Vídeos em Libras'],
            ['route' => 'admin.multimidia.imprensa.index', 'match' => 'admin.multimidia.imprensa.*', 'texto' => 'Imprensa'],
            ['route' => 'admin.multimidia.fotos.index',    'match' => 'admin.multimidia.fotos.*',    'texto' => 'Galeria de fotos'],
            ['route' => 'admin.multimidia.noticias.index', 'match' => 'admin.multimidia.noticias.*', 'texto' => 'Notícias'],
        ]],
        ['titulo' => 'Serviços', 'icone' => 'bi-briefcase', 'itens' => [
            ['route' => 'admin.servicos.apoio.index',       'match' => 'admin.servicos.apoio.*',       'texto' => 'Orientação e apoio'],
            ['route' => 'admin.servicos.oficinas.index',    'match' => 'admin.servicos.oficinas.*',    'texto' => 'Cursos e oficinas'],
            ['route' => 'admin.servicos.interprete.index',  'match' => 'admin.servicos.interprete.*',  'texto' => 'Intérprete de Libras'],
            ['route' => 'admin.servicos.carteirinha.index', 'match' => 'admin.servicos.carteirinha.*', 'texto' => 'Carteirinha de associado'],
        ]],
        ['titulo' => 'Futebol', 'icone' => 'bi-trophy', 'itens' => [
            ['route' => 'admin.futebol.elenco.index',     'match' => 'admin.futebol.elenco.*',     'texto' => 'Elenco'],
            ['route' => 'admin.futebol.jogos.index',      'match' => 'admin.futebol.jogos.*',      'texto' => 'Jogos e resultados'],
            ['route' => 'admin.futebol.tabela.index',     'match' => 'admin.futebol.tabela.*',     'texto' => 'Tabela de classificação'],
            ['route' => 'admin.futebol.categorias.index', 'match' => 'admin.futebol.categorias.*', 'texto' => 'Categorias'],
            ['route' => 'admin.futebol.midias.index',     'match' => 'admin.futebol.midias.*',     'texto' => 'Fotos e vídeos'],
        ]],
    ];

    $itemAtivo = fn ($i) => isset($i['secao']) ? $secaoAtual === $i['secao'] : request()->routeIs($i['match']);

    // Só mostra o que existe: rota registrada e, nas seções da Home, seção cadastrada no model.
    $itemExiste = fn ($i) => \Illuminate\Support\Facades\Route::has($i['route'])
        && (! isset($i['secao']) || isset($secoes[$i['secao']]));
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard.index') }}" class="brand-link">
            <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">Sistema</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">

                <li class="nav-item">
                    <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @foreach ($grupos as $grupo)
                    @php
                        $itens  = array_values(array_filter($grupo['itens'], $itemExiste));
                        $aberto = collect($itens)->contains(fn ($i) => $itemAtivo($i));
                    @endphp

                    @if (count($itens))
                        <li class="nav-item {{ $aberto ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $aberto ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $grupo['icone'] }}"></i>
                                <p>{{ $grupo['titulo'] }} <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                @foreach ($itens as $i)
                                    <li class="nav-item">
                                        <a href="{{ route($i['route'], $i['params'] ?? []) }}"
                                           class="nav-link {{ $itemAtivo($i) ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>{{ $i['texto'] }}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach

                @if (\Illuminate\Support\Facades\Route::has('admin.calendario-eventos.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.calendario-eventos.index') }}"
                           class="nav-link {{ request()->routeIs('admin.calendario-eventos.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-event"></i>
                            <p>Calendário de eventos</p>
                        </a>
                    </li>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('admin.contato.mensagens.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.contato.mensagens.index') }}"
                           class="nav-link {{ request()->routeIs('admin.contato.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-chat-dots"></i>
                            <p>Fale conosco</p>
                        </a>
                    </li>
                @endif

                @can('manage_users')
                    <li class="nav-item {{ request()->routeIs('users.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-gear"></i>
                            <p>Usuários <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Listando Usuários</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan

                @can('is-admin')
                    <li class="nav-item {{ request()->routeIs('permissions.*', 'roles.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('permissions.*', 'roles.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-shield-lock"></i>
                            <p>Controle de Acesso <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Permissões</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Perfis (roles)</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan

            </ul>
        </nav>
    </div>
</aside>