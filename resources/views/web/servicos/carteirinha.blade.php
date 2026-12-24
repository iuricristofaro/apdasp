@extends('web.layouts.app')

@section('content')

<header class="pagina-topo">
    <div class="container">
    <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Serviços<span>›</span>Carteirinha de associado</div>
    <h1>Carteirinha de associado</h1>
    <p>Peça a primeira via ou renove a sua carteirinha.</p>
    </div>
</header>
    <section class="secao">
      <div class="container">
        <div class="duas-colunas">
          <div>
            <div class="cartao-previa" role="img" aria-label="Exemplo de carteirinha">
              <div class="foto3x4">Foto 3x4</div>
              <div><p><b>Nome do associado</b></p><p>Matrícula 0000</p><p>Validade 00/0000</p></div>
            </div>
            <h2 style="margin-top:1.5rem">Como obter</h2>
            <ol class="beneficios" style="padding-left:1.2rem;list-style:decimal"><li>Seja associado em dia com a anuidade.</li><li>Preencha o pedido e envie uma foto 3x4.</li><li>Retire na sede ou receba por e-mail em PDF.</li></ol>
          </div>
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
          <form class="form" action="{{ route('carteirinha-de-associado.store') }}" method="POST" enctype="multipart/form-data" novalidate>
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
            <div class="linha">
              <label>Matrícula (se tiver) <input type="text" name="matricula"></label>
              <label>Tipo de pedido <select name="tipo"><option>Primeira via</option><option>Renovação</option><option>Segunda via</option></select></label>
            </div>
            <label>Foto 3x4 <input type="file" name="foto" accept="image/*"></label>
            <button class="botao" type="submit">Pedir carteirinha</button>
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
