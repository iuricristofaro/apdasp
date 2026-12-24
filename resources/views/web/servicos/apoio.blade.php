@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
      <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Serviços<span>›</span>Orientação e apoio</div>
        <h1>Orientação e apoio</h1>
        <p>Informação sobre direitos, benefícios e acesso a serviços.</p>
      </div>
    </header>
    <section class="secao">
      <div class="container">
        <div class="grade-3">
          <div class="caixa"><h3>Direitos e leis</h3><p>Orientação sobre Libras, acessibilidade e direitos da pessoa surda.</p></div>
          <div class="caixa amarela"><h3>Saúde e benefícios</h3><p>Como acessar atendimento, documentos e benefícios.</p></div>
          <div class="caixa"><h3>Trabalho e estudo</h3><p>Apoio com currículo, vagas, matrícula e inclusão.</p></div>
        </div>
        <div class="duas-colunas">
          <div class="texto"><h2>Peça apoio</h2><p>Conte sua necessidade por escrito. A equipe responde por e-mail ou WhatsApp em mensagem.</p></div>
          @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
          <form class="form" action="{{ route('orientacao-e-apoio.store') }}" method="POST" novalidate>
            @csrf
            {{-- campo-isca anti-robô --}}
            <div style="position:absolute;left:-9999px" aria-hidden="true">
                <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <label>Nome completo <input type="text" name="nome" required></label>
            <div class="linha">
              <label>E-mail <input type="email" name="email" required></label>
              <label>WhatsApp (mensagem) <input type="tel" name="whatsapp" required></label>
            </div>
            <label>Assunto <select name="assunto"><option>Direitos</option><option>Saúde</option><option>Trabalho</option><option>Estudo</option><option>Outro</option></select></label>
            <label>Mensagem <textarea name="mensagem" rows="4" required></textarea></label>
            <button class="botao" type="submit">Enviar pedido</button>
          </form>
        </div>

      </div>
    </section>
<script>
    // Máscara simples do WhatsApp: (11) 99999-9999
    document.getElementById('whatsapp')?.addEventListener('input', function (e) {
        let v = e.target.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 10)      v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
        else if (v.length > 6)  v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
        else if (v.length > 2)  v = v.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
        e.target.value = v;
    });
</script>
@endsection
