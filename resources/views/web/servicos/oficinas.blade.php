@extends('web.layouts.app')

@section('content')
<style>
    .curso-item {
        display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        background: #fff; border: 1px solid #d9dee8; border-left: 6px solid #ffe600;
        border-radius: 8px; padding: 1rem 1.25rem; margin-bottom: .9rem;
    }
    .curso-item h3 { font-size: 1.15rem; margin: 0 0 .25rem; color: #0b2f63; }
    .curso-item .meta { color: #55607a; font-size: .95rem; margin: 0; }
    .curso-item .desc { margin: .35rem 0 0; font-size: .95rem; }
    .curso-item .btn-inscrever {
        background: #1557a8; color: #fff; border: 0; border-radius: 6px;
        padding: .7rem 1.2rem; font-weight: 700; white-space: nowrap; cursor: pointer;
    }
    .curso-item .btn-inscrever:hover { background: #0f4488; }
    .curso-item .btn-inscrever[disabled] { background: #9aa5b8; cursor: not-allowed; }
    dialog.inscricao { border: 0; border-radius: 10px; padding: 1.5rem; width: min(520px, 92vw); }
    dialog.inscricao::backdrop { background: rgba(11, 47, 99, .55); }
    @media (max-width: 600px) { .curso-item { flex-direction: column; align-items: stretch; } }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Serviços › Cursos e oficinas</nav>
    <h1>Cursos e oficinas</h1>
    <p>Formação, arte e esporte para toda a comunidade.</p>
</section>

<section class="container py-5">

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-warning" role="alert">{{ session('error') }}</div>
    @endif

    @forelse ($oficinas as $oficina)
        <article class="curso-item">
            <div>
                <h3>{{ $oficina->titulo }}</h3>
                @if ($oficina->meta !== '')
                    <p class="meta">{{ $oficina->meta }}</p>
                @endif
                @if ($oficina->descricao)
                    <p class="desc">{{ $oficina->descricao }}</p>
                @endif
            </div>

            @if ($oficina->aceita_inscricao)
                <button type="button" class="btn-inscrever js-inscrever"
                        data-id="{{ $oficina->id }}"
                        data-titulo="{{ $oficina->titulo }}"
                        data-action="{{ route('oficinas.inscrever', $oficina) }}">
                    Quero me inscrever
                </button>
            @else
                <button type="button" class="btn-inscrever" disabled>
                    {{ $oficina->esgotado ? 'Vagas esgotadas' : 'Inscrições encerradas' }}
                </button>
            @endif
        </article>
    @empty
        <p class="text-muted">Em breve, novos cursos e oficinas.</p>
    @endforelse
</section>

{{-- Janela de inscrição (uma só, reaproveitada por todos os cursos) --}}
<dialog class="inscricao" id="dlg-inscricao" aria-labelledby="dlg-titulo">
    <form method="POST" action="" id="form-inscricao" novalidate>
        @csrf
        <input type="hidden" name="oficina_id" id="oficina_id" value="{{ old('oficina_id') }}">

        {{-- campo-isca anti-robô --}}
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <h2 class="h5 mb-1" id="dlg-titulo">Inscrição</h2>
        <p class="text-muted small mb-3" id="dlg-curso"></p>

        <div class="mb-3">
            <label for="i-nome" class="form-label fw-bold">Nome completo</label>
            <input type="text" id="i-nome" name="nome" value="{{ old('nome') }}" autocomplete="name"
                   class="form-control @error('nome') is-invalid @enderror">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="i-email" class="form-label fw-bold">E-mail</label>
                <input type="email" id="i-email" name="email" value="{{ old('email') }}" autocomplete="email"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="i-whatsapp" class="form-label fw-bold">WhatsApp (mensagem)</label>
                <input type="tel" id="i-whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                       placeholder="(11) 99999-9999" inputmode="numeric" autocomplete="tel"
                       class="form-control @error('whatsapp') is-invalid @enderror">
                @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="i-mensagem" class="form-label fw-bold">Mensagem <span class="fw-normal text-muted">(opcional)</span></label>
            <textarea id="i-mensagem" name="mensagem" rows="3" maxlength="500"
                      class="form-control @error('mensagem') is-invalid @enderror">{{ old('mensagem') }}</textarea>
            @error('mensagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <p class="small text-muted">Usamos os dados enviados só para falar com você sobre o curso.</p>

        <div class="d-flex gap-2 justify-content-end">
            <button type="button" class="btn btn-outline-secondary" id="dlg-fechar">Cancelar</button>
            <button type="submit" class="btn btn-primary">Enviar inscrição</button>
        </div>
    </form>
</dialog>

<script>
    (function () {
        const dlg   = document.getElementById('dlg-inscricao');
        const form  = document.getElementById('form-inscricao');
        const campo = document.getElementById('oficina_id');
        const nome  = document.getElementById('dlg-curso');

        function abrir(btn) {
            form.action  = btn.dataset.action;
            campo.value  = btn.dataset.id;
            nome.textContent = btn.dataset.titulo;
            dlg.showModal();
        }

        document.querySelectorAll('.js-inscrever').forEach(b => b.addEventListener('click', () => abrir(b)));
        document.getElementById('dlg-fechar').addEventListener('click', () => dlg.close());
        // clicar fora da janela fecha
        dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });

        // Se o envio deu erro de validação, reabre a janela do mesmo curso.
        @if ($errors->any() && old('oficina_id'))
            const volta = document.querySelector('.js-inscrever[data-id="{{ (int) old('oficina_id') }}"]');
            if (volta) abrir(volta);
        @endif

        // Máscara simples do WhatsApp: (11) 99999-9999
        document.getElementById('i-whatsapp').addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '').slice(0, 11);
            if (v.length > 10)      v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
            else if (v.length > 6)  v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
            else if (v.length > 2)  v = v.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
            e.target.value = v;
        });
    })();
</script>
@endsection
