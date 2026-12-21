@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Serviços › Orientação e apoio</nav>
    <h1>Orientação e apoio</h1>
    <p>Informação sobre direitos, benefícios e acesso a serviços.</p>
</section>

<section class="container py-5">

    {{-- Cartões fixos --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <article class="card-info card-azul">
                <h3>Direitos e leis</h3>
                <p>Orientação sobre Libras, acessibilidade e direitos da pessoa surda.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info card-amarelo">
                <h3>Saúde e benefícios</h3>
                <p>Como acessar atendimento, documentos e benefícios.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card-info card-azul">
                <h3>Trabalho e estudo</h3>
                <p>Apoio com currículo, vagas, matrícula e inclusão.</p>
            </article>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-5">
            <h2>Peça apoio</h2>
            <p>Conte sua necessidade por escrito. A equipe responde por e-mail ou WhatsApp em mensagem.</p>
            <p class="small text-muted">
                Usamos os dados enviados só para responder ao seu pedido.
            </p>
        </div>

        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('apoio.store') }}" method="POST" novalidate>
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

                    <div class="col-12">
                        <label for="assunto" class="form-label fw-bold">Assunto</label>
                        <select id="assunto" name="assunto" class="form-select @error('assunto') is-invalid @enderror">
                            @foreach ($assuntos as $assunto)
                                <option value="{{ $assunto }}" @selected(old('assunto') === $assunto)>{{ $assunto }}</option>
                            @endforeach
                        </select>
                        @error('assunto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="mensagem" class="form-label fw-bold">Mensagem</label>
                        <textarea id="mensagem" name="mensagem" rows="6" maxlength="3000"
                                  class="form-control @error('mensagem') is-invalid @enderror">{{ old('mensagem') }}</textarea>
                        @error('mensagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
