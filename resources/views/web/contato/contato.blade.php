@extends('web.layouts.app')

@section('content')
@php
    $linkInterprete = \Illuminate\Support\Facades\Route::has('interprete') ? route('interprete') : url('/interprete-de-libras');
@endphp
<style>
    .ct-card { background: #fff; border: 1px solid #d9dee8; border-top: 4px solid #1557a8; border-radius: 6px; padding: 1rem 1.1rem; margin-bottom: 1rem; font-size: .92rem; line-height: 1.6; }
    .ct-card.amarelo { border-top-color: #e6c800; }
    .ct-card h2 { font-size: .95rem; font-weight: 800; color: #1557a8; margin: 0 0 .3rem; }
    .ct-card p { margin: 0; }
    .ct-card a { color: #1557a8; font-weight: 700; }
    .ct-mapa { margin-top: 1.5rem; border: 1px solid #d9dee8; border-radius: 8px; overflow: hidden; }
    .ct-mapa iframe { width: 100%; height: 340px; border: 0; display: block; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Fale Conosco</nav>
    <h1>Fale conosco</h1>
    <p>Mande sua mensagem por escrito. Respondemos por e-mail ou WhatsApp.</p>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            @if ($dados->endereco_linhas)
                <div class="ct-card">
                    <h2>Endereço</h2>
                    @foreach ($dados->endereco_linhas as $linha)
                        <p>{{ $linha }}</p>
                    @endforeach
                </div>
            @endif

            @if ($dados->whatsapp_link)
                <div class="ct-card amarelo">
                    <h2>WhatsApp (somente mensagem)</h2>
                    <p><a href="{{ $dados->whatsapp_link }}" target="_blank" rel="noopener">{{ $dados->whatsapp_formatado }}</a></p>
                </div>
            @endif

            @if ($dados->email)
                <div class="ct-card">
                    <h2>E-mail</h2>
                    <p><a href="mailto:{{ $dados->email }}">{{ $dados->email }}</a></p>
                </div>
            @endif

            <div class="ct-card amarelo">
                <h2>Atendimento na sede</h2>
                <p>{{ $dados->atendimento ?: 'Dias e horários a definir.' }}</p>
                <p>Se precisar de intérprete de Libras, <a href="{{ $linkInterprete }}">solicite aqui</a>.</p>
            </div>
        </div>

        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('contato.store') }}" method="POST" novalidate>
                @csrf

                {{-- campo-isca anti-robô --}}
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nome" class="form-label fw-bold">Nome</label>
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
                        <label for="assunto" class="form-label fw-bold">Assunto</label>
                        <select id="assunto" name="assunto" class="form-select @error('assunto') is-invalid @enderror">
                            @foreach ($assuntos as $a)
                                <option value="{{ $a }}" @selected(old('assunto') === $a)>{{ $a }}</option>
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
                        <div class="form-check">
                            <input class="form-check-input @error('consentimento') is-invalid @enderror" type="checkbox"
                                   id="consentimento" name="consentimento" value="1" @checked(old('consentimento'))>
                            <label class="form-check-label" for="consentimento">
                                Concordo em informar meus dados para receber a resposta da APDASP.
                            </label>
                            @error('consentimento') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-lg">Enviar mensagem</button>
                        <p class="small text-muted mt-2 mb-0">Respondemos assim que possível, por escrito.</p>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($dados->mapa_url)
        <div class="ct-mapa">
            <iframe src="{{ $dados->mapa_url }}" title="Mapa da sede da APDASP" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    @endif
</section>
@endsection
