@extends('admin.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Associação › Associe-se</nav>
    <h1>Associe-se</h1>
    <p>Faça parte da comunidade APDASP e participe de esporte, cultura e lazer.</p>
</section>

<section class="container py-5">
    <div class="row g-5">

        {{-- Vantagens --}}
        <div class="col-lg-5">
            <h2>Vantagens de ser associado</h2>
            <ul class="vantagens list-unstyled">
                <li>Participação nos campeonatos e eventos</li>
                <li>Carteirinha de associado</li>
                <li>Acesso aos serviços e oficinas</li>
                <li>Direito a voto nas assembleias</li>
                <li>Descontos com parceiros</li>
            </ul>
            <p>Valor e forma de pagamento da anuidade: <strong>a definir</strong>.</p>
        </div>

        {{-- Formulário --}}
        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('associe-se.store') }}" method="POST" novalidate>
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
                        <label for="data_nascimento" class="form-label fw-bold">Data de nascimento</label>
                        <input type="date" id="data_nascimento" name="data_nascimento"
                               value="{{ old('data_nascimento') }}" max="{{ date('Y-m-d') }}"
                               class="form-control @error('data_nascimento') is-invalid @enderror">
                        @error('data_nascimento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cidade" class="form-label fw-bold">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}"
                               class="form-control @error('cidade') is-invalid @enderror">
                        @error('cidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="interesse" class="form-label fw-bold">Interesse</label>
                        <select id="interesse" name="interesse"
                                class="form-select @error('interesse') is-invalid @enderror">
                            @foreach ($interesses as $opcao)
                                <option value="{{ $opcao }}" @selected(old('interesse') === $opcao)>{{ $opcao }}</option>
                            @endforeach
                        </select>
                        @error('interesse') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" id="aceita_estatuto" name="aceita_estatuto" value="1"
                                   class="form-check-input @error('aceita_estatuto') is-invalid @enderror"
                                   @checked(old('aceita_estatuto'))>
                            <label for="aceita_estatuto" class="form-check-label">
                                Li e aceito o <a href="{{ route('estatuto') }}" target="_blank">estatuto da associação</a>.
                            </label>
                            @error('aceita_estatuto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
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