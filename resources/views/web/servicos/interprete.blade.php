@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Serviços › Intérprete de Libras</nav>
    <h1>Intérprete de Libras</h1>
    <p>Solicite um intérprete para eventos, reuniões e atendimentos.</p>
</section>

<section class="container py-5">

    {{-- Passo a passo --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <article class="card-info">
                <span class="passo">1</span>
                <h3>Preencha o pedido</h3>
                <p>Informe data, horário e local.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info">
                <span class="passo">2</span>
                <h3>Confirmação</h3>
                <p>A equipe responde por e-mail ou WhatsApp.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info">
                <span class="passo">3</span>
                <h3>Atendimento</h3>
                <p>O intérprete acompanha a atividade.</p>
            </article>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-5">
            <h2>Antes de pedir</h2>
            <p>Solicite com a maior antecedência possível. Descreva o tipo de evento e quanto tempo ele deve durar.</p>
            {{-- Quando a diretoria definir o prazo, troque o texto abaixo (e a constante ANTECEDENCIA_MINIMA_DIAS no model). --}}
            <p>Prazo mínimo e regras do serviço: <strong>a definir</strong>.</p>
            <p class="small text-muted">Usamos os dados enviados só para responder ao seu pedido.</p>
        </div>

        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('interprete.store') }}" method="POST" novalidate>
                @csrf

                {{-- campo-isca anti-robô --}}
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome" class="form-label fw-bold">Nome completo</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                               class="form-control @error('nome') is-invalid @enderror" autocomplete="name">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="whatsapp" class="form-label fw-bold">WhatsApp (mensagem)</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                               placeholder="(11) 99999-9999" inputmode="numeric"
                               class="form-control @error('whatsapp') is-invalid @enderror" autocomplete="tel">
                        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="data_evento" class="form-label fw-bold">Data</label>
                        <input type="date" id="data_evento" name="data_evento" value="{{ old('data_evento') }}"
                               min="{{ $dataMinima }}"
                               class="form-control @error('data_evento') is-invalid @enderror">
                        @error('data_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="horario" class="form-label fw-bold">Horário</label>
                        <input type="time" id="horario" name="horario" value="{{ old('horario') }}"
                               class="form-control @error('horario') is-invalid @enderror">
                        @error('horario') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="local_atividade" class="form-label fw-bold">Local e tipo de atividade</label>
                        <textarea id="local_atividade" name="local_atividade" rows="4" maxlength="1500"
                                  class="form-control @error('local_atividade') is-invalid @enderror">{{ old('local_atividade') }}</textarea>
                        @error('local_atividade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Enviar pedido</button>
                    </div>
                </div>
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
