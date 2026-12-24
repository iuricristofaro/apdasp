@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Associação<span>›</span>Associe-se</div>
        <h1>Associe-se</h1>
        <p>Faça parte da comunidade APDASP e participe de esporte, cultura e lazer.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="duas-colunas">

            {{-- Vantagens --}}
            <div>
                <h2>Vantagens de ser associado</h2>
                <ul class="beneficios">
                    <li>Participação nos campeonatos e eventos</li>
                    <li>Carteirinha de associado</li>
                    <li>Acesso aos serviços e oficinas</li>
                    <li>Direito a voto nas assembleias</li>
                    <li>Descontos com parceiros</li>
                </ul>
                <p style="margin-top:1rem">Valor e forma de pagamento da anuidade: <b>a definir</b>.</p>
            </div>

            {{-- Formulário --}}
            <form class="form" action="{{ route('associe-se.store') }}" method="POST" novalidate>
                @csrf

                @if (session('success'))
                    <div role="status" style="background:#e6f4ea;border:2px solid #1e7a3c;color:#14532d;border-radius:6px;padding:.9rem 1rem;font-weight:700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- campo-isca anti-robô --}}
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <label>Nome completo
                    <input type="text" name="nome" value="{{ old('nome') }}" autocomplete="name">
                    @error('nome') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                </label>

                <div class="linha">
                    <label>E-mail
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email">
                        @error('email') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                    </label>
                    <label>WhatsApp (mensagem)
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                               placeholder="(11) 99999-9999" inputmode="numeric" autocomplete="tel">
                        @error('whatsapp') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div class="linha">
                    <label>Data de nascimento
                        <input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" max="{{ date('Y-m-d') }}">
                        @error('data_nascimento') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                    </label>
                    <label>Cidade
                        <input type="text" name="cidade" value="{{ old('cidade') }}">
                        @error('cidade') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label>Interesse
                    <select name="interesse">
                        @foreach ($interesses as $opcao)
                            <option value="{{ $opcao }}" @selected(old('interesse') === $opcao)>{{ $opcao }}</option>
                        @endforeach
                    </select>
                    @error('interesse') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                </label>

                <div>
                    <label class="aceite">
                        <input type="checkbox" name="aceita_estatuto" value="1" @checked(old('aceita_estatuto'))>
                        <span>Li e aceito o <a href="{{ route('estatuto') }}" target="_blank" rel="noopener">estatuto da associação</a>.</span>
                    </label>
                    @error('aceita_estatuto') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                </div>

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