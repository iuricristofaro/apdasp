@extends('web.layouts.app')

@section('content')

  {{-- ===== SLIDER ===== --}}
  @if ($slider->isNotEmpty())
  <section class="banner" id="banner" role="region" aria-roledescription="carrossel" aria-label="Destaques da APDASP">
    <ul class="banner-trilho" id="bannerTrilho">
      @foreach ($slider as $s)
        <li class="banner-slide {{ $s->tema === 'amarelo' ? 'amarelo' : ($s->tema === 'azul' ? 'azul' : '') }} {{ $s->forma ? '' : 'sem-forma' }}"
            role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} de {{ $loop->count }}"
            @if ($s->imagem_url) style="--imagem:url('{{ $s->imagem_url }}')" @endif>
          <div class="container">
            <div>
              <h2>{!! $s->titulo_html !!}</h2>
              @if ($s->descricao)<p>{{ $s->descricao }}</p>@endif
              <div class="hero-acoes">
                @if ($s->botao)<a class="botao" href="{{ $s->link ?: '#' }}">{{ $s->botao }}</a>@endif
                @if ($s->botao2)<a class="botao vazado" href="{{ $s->link2 ?: '#' }}">{{ $s->botao2 }}</a>@endif
              </div>
            </div>
            @if ($s->forma)
              <div class="hero-forma" role="img" aria-label="Formas azul e amarela do logotipo da APDASP"></div>
            @endif
          </div>
        </li>
      @endforeach
    </ul>
    <div class="banner-controles">
      <button type="button" id="bannerAnt" aria-label="Slide anterior">&#8249;</button>
      <div class="banner-pontos" id="bannerPontos"></div>
      <button type="button" id="bannerProx" aria-label="Próximo slide">&#8250;</button>
      <button type="button" class="banner-pausa" id="bannerPausa" aria-label="Pausar rotação automática">Pausar</button>
    </div>
  </section>
  @endif

  {{-- ===== ÚLTIMAS NOTÍCIAS ===== --}}
  @if ($noticias->isNotEmpty())
  <section class="secao">
    <div class="container">
      <div class="secao-cabeca">
        <h2>Últimas notícias</h2>
        <a href="#">Ver todas</a>
      </div>
      <div class="noticias">
        @php $destaque = $noticias->first(); @endphp
        <article>
          <div class="destaque-foto">
            @if ($destaque->imagem_url)
              <img src="{{ $destaque->imagem_url }}" alt="">
            @else
              Foto da matéria principal
            @endif
          </div>
          <span class="data">{{ $destaque->data_extenso }}</span>
          <h3><a href="{{ $destaque->link ?: '#' }}">{{ $destaque->titulo }}</a></h3>
          @if ($destaque->descricao)<p>{{ $destaque->descricao }}</p>@endif
        </article>
        <ul class="noticias-lista">
          @foreach ($noticias->slice(1) as $n)
            <li><span class="data">{{ $n->data?->format('d/m/Y') }}</span><br><a href="{{ $n->link ?: '#' }}">{{ $n->titulo }}</a></li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>
  @endif

  {{-- ===== CALENDÁRIO DE EVENTOS ===== --}}
  @if ($calendario->isNotEmpty())
  <section class="secao suave" id="calendario">
    <div class="container">
      <div class="secao-cabeca">
        <h2>Calendário de eventos</h2>
        <a href="#">Calendário completo</a>
      </div>
      <ul class="eventos">
        @foreach ($calendario as $e)
          <li class="evento {{ $e->categoria === 'futebol' ? 'jogo' : '' }}">
            <div class="evento-data"><b>{{ $e->dia }}</b><small>{{ $e->mes_abrev }}</small></div>
            <div>
              <h3>{{ $e->titulo }}</h3>
              <p>{{ collect([$e->hora, $e->local])->filter()->implode(' – ') }}</p>
            </div>
            <span class="etiqueta">{{ \App\Models\AdminHome::CATEGORIAS[$e->categoria] ?? '' }}</span>
          </li>
        @endforeach
      </ul>
    </div>
  </section>
  @endif

  {{-- ===== SERVIÇOS ===== --}}
  @if ($servicos->isNotEmpty())
  <section class="secao">
    <div class="container">
      <div class="secao-cabeca"><h2>Serviços</h2></div>
      <div class="servicos">
        @foreach ($servicos as $sv)
          <a href="{{ $sv->link ?: '#' }}"><h3>{{ $sv->titulo }}</h3><p>{{ $sv->descricao }}</p></a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  {{-- ===== PARCEIROS (slider) ===== --}}
  @if ($parceiros->isNotEmpty())
  <section class="secao" id="parceiros">
    <div class="container">
      <div class="secao-cabeca">
        <h2>Parceiros</h2>
        <a href="#">Seja um parceiro</a>
      </div>
      <div class="slider" id="sliderParceiros" role="region" aria-roledescription="carrossel" aria-label="Parceiros da APDASP">
        <button class="slider-seta anterior" type="button" aria-label="Parceiros anteriores">&#8249;</button>
        <div class="slider-janela">
          <ul class="slider-trilho">
            @foreach ($parceiros as $p)
              <li class="slide">
                <a href="{{ $p->link ?: '#' }}">
                  @if ($p->imagem_url)<img src="{{ $p->imagem_url }}" alt="{{ $p->titulo }}">@else<span>{{ $p->titulo }}</span>@endif
                </a>
              </li>
            @endforeach
          </ul>
        </div>
        <button class="slider-seta proximo" type="button" aria-label="Próximos parceiros">&#8250;</button>
      </div>
      <div class="slider-pontos" id="pontosParceiros"></div>
    </div>
  </section>
  @endif

@endsection

@push('scripts')
  <script src="{{ asset('js/home.js') }}"></script>
@endpush
