@extends('web.layouts.app')

@section('content')
<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Social › Seja voluntário</nav>
    <h1>Seja voluntário</h1>
    <p>Doe seu tempo e talento para fortalecer a comunidade.</p>
</section>

<section class="container py-5">
    <div class="row g-5">

        {{-- Como ajudar --}}
        <div class="col-lg-5">
            <h2>Como você pode ajudar</h2>
            <ul class="vantagens list-unstyled">
                <li>Apoio em eventos e campeonatos</li>
                <li>Organização de ações sociais</li>
                <li>Interpretação e ensino de Libras</li>
                <li>Fotografia, vídeo e comunicação</li>
                <li>Arrecadação e parcerias</li>
            </ul>
        </div>

        {{-- Formulário --}}
        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('voluntario.store') }}" method="POST" novalidate>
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
                        <label for="area_interesse" class="form-label fw-bold">Área de interesse</label>
                        <select id="area_interesse" name="area_interesse"
                                class="form-select @error('area_interesse') is-invalid @enderror">
                            @foreach ($areas as $area)
                                <option value="{{ $area }}" @selected(old('area_interesse') === $area)>{{ $area }}</option>
                            @endforeach
                        </select>
                        @error('area_interesse') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="disponibilidade" class="form-label fw-bold">Disponibilidade</label>
                        <textarea id="disponibilidade" name="disponibilidade" rows="4" placeholder="Dias e horários"
                                  class="form-control @error('disponibilidade') is-invalid @enderror">{{ old('disponibilidade') }}</textarea>
                        @error('disponibilidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Quero ser voluntário</button>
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