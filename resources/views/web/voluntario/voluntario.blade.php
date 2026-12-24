@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
        <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Social<span>›</span>Seja voluntário</div>
        <h1>Seja voluntário</h1>
        <p>Doe seu tempo e talento para fortalecer a comunidade.</p>
    </div>
</header>

<section class="secao">
    <div class="container">
        <div class="duas-colunas">

            {{-- Como ajudar --}}
            <div>
                <h2>Como você pode ajudar</h2>
                <ul class="beneficios">
                    <li>Apoio em eventos e campeonatos</li>
                    <li>Organização de ações sociais</li>
                    <li>Interpretação e ensino de Libras</li>
                    <li>Fotografia, vídeo e comunicação</li>
                    <li>Arrecadação e parcerias</li>
                </ul>
            </div>

            {{-- Formulário --}}
            <form class="form" action="{{ route('voluntario.store') }}" method="POST" novalidate>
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

                <label>Área de interesse
                    <select name="area_interesse">
                        @foreach ($areas as $area)
                            <option value="{{ $area }}" @selected(old('area_interesse') === $area)>{{ $area }}</option>
                        @endforeach
                    </select>
                    @error('area_interesse') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                </label>

                <label>Disponibilidade
                    <textarea name="disponibilidade" rows="3" placeholder="Dias e horários">{{ old('disponibilidade') }}</textarea>
                    @error('disponibilidade') <span role="alert" style="color:#b00020;font-weight:400;font-size:.9rem">{{ $message }}</span> @enderror
                </label>

                <button class="botao" type="submit">Quero ser voluntário</button>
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