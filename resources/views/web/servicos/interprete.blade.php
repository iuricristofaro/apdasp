@extends('web.layouts.app')

@section('content')
    <header class="pagina-topo">
        <div class="container">
            <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Serviços<span>›</span>Intérprete de Libras</div>
            <h1>Intérprete de Libras</h1>
            <p>Solicite um intérprete para eventos, reuniões e atendimentos.</p>
        </div>
    </header>
<section class="secao">
      <div class="container">
        <ol class="passos">
          <li><h3>Preencha o pedido</h3><p>Informe data, horário e local.</p></li>
          <li><h3>Confirmação</h3><p>A equipe responde por e-mail ou WhatsApp.</p></li>
          <li><h3>Atendimento</h3><p>O intérprete acompanha a atividade.</p></li>
        </ol>
        <div class="duas-colunas">
          <div class="texto"><h2>Antes de pedir</h2><p>Solicite com a maior antecedência possível. Descreva o tipo de evento e quanto tempo ele deve durar.</p><p>Prazo mínimo e regras do serviço: <b>a definir</b>.</p></div>
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            <form class="form" action="{{ route('interprete-de-libras.store') }}" method="POST" novalidate>
                @csrf
                {{-- campo-isca anti-robô --}}
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <label>Nome completo <input type="text" name="nome" class="@error('nome') is-invalid @enderror" value="{{ old('nome') }}" required></label>
                @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="linha">
                <label>E-mail <input type="email" name="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" autocomplete="email" required></label>
                <label>WhatsApp (mensagem) <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}"
                               placeholder="(11) 99999-9999" inputmode="numeric"
                               class="@error('whatsapp') is-invalid @enderror" autocomplete="tel" required></label>
                </div>
                <div class="linha">
                <label>Data <input type="date" name="data" value="{{ old('data') }}"
                               min="{{ $dataMinima }}"
                               class="@error('data') is-invalid @enderror"  required></label>
                @error('data') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <label>Horário <input type="time" name="hora" value="{{ old('horario') }}"
                               class="@error('horario') is-invalid @enderror" required></label>
                </div>
                <label>Local e tipo de atividade <textarea name="detalhes" rows="3" class="@error('local_atividade') is-invalid @enderror" required>{{ old('local_atividade') }}</textarea></label>
                @error('local_atividade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <button class="botao" type="submit">Solicitar intérprete</button>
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
