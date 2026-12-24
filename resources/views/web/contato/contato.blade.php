@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
      <div class="container">
        <div class="migalhas"><a href="index.html">Home</a><span>›</span>Fale Conosco</div>
        <h1>Fale conosco</h1>
        <p>Mande sua mensagem por escrito. Respondemos por e-mail ou WhatsApp.</p>
      </div>
    </header>
    <section class="secao">
      <div class="container">
        <div class="duas-colunas">
          <div class="contato-info">
            @if ($dados->endereco_linhas)
            <div class="caixa"><h3>Endereço</h3>
                @foreach ($dados->endereco_linhas as $linha)
                    <p>{{ $linha }}</p>
                @endforeach
            </div>
            @endif
            @if ($dados->whatsapp_link)
            <div class="caixa amarela"><h3>WhatsApp (somente mensagem)</h3><p><a href="{{ $dados->whatsapp_link }}" target="_blank" rel="noopener">{{ $dados->whatsapp_formatado }}</a></p></div>
            @endif
            @if ($dados->email)
            <div class="caixa"><h3>E-mail</h3><p><a href="mailto:{{ $dados->email }}">{{ $dados->email }}</a></p></div>
            @endif
            @if ($dados->atendimento_sede)
            <div class="caixa amarela"><h3>Atendimento na sede</h3><p>Dias e horários a definir.</p><p>Se precisar de intérprete de Libras, <a href="interprete-de-libras.html">solicite aqui</a>.</p></div>
            @endif
          </div>
           @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
          <form class="form" action="{{ route('contato.store') }}" method="POST" novalidate>
            @csrf
            <div class="linha">
              <label>Nome 
                <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                               class="form-control @error('nome') is-invalid @enderror" autocomplete="name">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </label>
              <label>E-mail 
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </label>
            </div>
            <div class="linha">
              <label>WhatsApp (mensagem) 
                <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                               placeholder="(11) 99999-9999" inputmode="numeric"
                               class="form-control @error('whatsapp') is-invalid @enderror" autocomplete="tel">
                        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </label>
              <label>Assunto
                <select id="assunto" name="assunto" class="form-control @error('assunto') is-invalid @enderror">
                    @foreach ($assuntos as $assunto)
                        <option value="{{ $assunto }}">{{ $assunto }}</option>
                    @endforeach
                    @error('assunto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </select>
              </label>
            </div>
            <label>Mensagem 
               <textarea id="mensagem" name="mensagem" rows="6"
                                  class="form-control @error('mensagem') is-invalid @enderror">{{ old('mensagem') }}</textarea>
                        @error('mensagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </label>
            <label class="aceite form-check-input @error('consentimento') is-invalid @enderror" for="consentimento">
                <input type="checkbox" name="aceite" id="consentimento" value="1" @checked(old('consentimento')) required> Concordo em informar meus dados para receber a resposta da APDASP.
            </label>

            <button class="botao" type="submit" style="background:var(--azul);border-color:var(--azul);color:#fff">Enviar mensagem</button>
            <span class="ajuda">Respondemos assim que possível, por escrito.</span>
          </form>
        </div>

        <!-- Mapa: troque o conteúdo pelo iframe do Google Maps (Compartilhar > Incorporar um mapa):
             <iframe src="URL_DO_MAPA" title="Mapa da sede da APDASP" loading="lazy" allowfullscreen></iframe> -->
            @if ($dados->mapa_url)
                <div class="mapa"> 
                    <iframe src="{{ $dados->mapa_url }}" title="Mapa da sede da APDASP" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            @endif
        </div>
</section>
@endsection