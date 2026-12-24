  <!-- MENU -->
  <nav class="menu" id="menu" aria-label="Principal">
    <ul class="menu-lista">
      <li><a href="{{ url('/') }}" aria-current="page">Home</a></li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Associação</button>
        <ul class="submenu">
          <li><a href="{{ route('quem-somos') }}">Quem somos</a></li>
          <li><a href="{{ route('nossa-historia') }}">Nossa história</a></li>
          <li><a href="{{ route('diretoria') }}">Diretoria</a></li>
          <li><a href="{{ route('estatuto') }}">Estatuto</a></li>
          <li><a href="{{ route('transparencia') }}">Transparência</a></li>
          <li><a href="{{ route('associe-se') }}">Associe-se</a></li>
        </ul>
      </li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Esporte</button>
        <ul class="submenu">
          <li><a href="{!! route('modalidades') !!}">Modalidades</a></li>
          <li><a href="{!! route('atletas') !!}">Atletas</a></li>
          <li><a href="{!! route('campeonatos') !!}">Campeonatos</a></li>
          <li><a href="{!! route('resultados') !!}">Resultados</a></li>
        </ul>
      </li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Social</button>
        <ul class="submenu">
          <li><a href="{!! route('acoes-sociais') !!}">Ações sociais</a></li>
          <li><a href="{!! route('cultura-e-lazer') !!}">Cultura e lazer</a></li>
          <li><a href="{!! route('parceiros') !!}">Parceiros</a></li>
          <li><a href="{!! route('seja-voluntario') !!}">Seja voluntário</a></li>
        </ul>
      </li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Multimídia</button>
        <ul class="submenu">
          <li><a href="{!! route('noticias') !!}">Notícias</a></li>
          <li><a href="{!! route('galeria-de-fotos') !!}">Galeria de fotos</a></li>
          <li><a href="{!! route('videos-em-libras') !!}">Vídeos em Libras</a></li>
          <li><a href="{!! route('imprensa') !!}">Imprensa</a></li>
        </ul>
      </li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Serviços</button>
        <ul class="submenu">
          <li><a href="{!! route('interprete-de-libras') !!}">Intérprete de Libras</a></li>
          <li><a href="{!! route('cursos-e-oficinas') !!}">Cursos e oficinas</a></li>
          <li><a href="{!! route('orientacao-e-apoio') !!}">Orientação e apoio</a></li>
          <li><a href="{!! route('carteirinha-de-associado') !!}">Carteirinha de associado</a></li>
        </ul>
      </li>

      <li class="tem-sub">
        <button type="button" aria-expanded="false">Futebol</button>
        <ul class="submenu">
          <li><a href="{!! route('elenco') !!}">Elenco</a></li>
          <li><a href="{!! route('jogos-e-resultados') !!}">Jogos e resultados</a></li>
          <li><a href="{!! route('tabela-de-classificacao') !!}">Tabela de classificação</a></li>
          <li><a href="{!! route('categorias') !!}">Categorias</a></li>
          <li><a href="{!! route('fotos-e-videos') !!}">Fotos e vídeos</a></li>
        </ul>
      </li>

      <li><a href="{!! route('calendario-de-eventos') !!}">Calendário de Eventos</a></li>
      <li><a href="{!! route('contato') !!}">Fale Conosco</a></li>
    </ul>
  </nav>