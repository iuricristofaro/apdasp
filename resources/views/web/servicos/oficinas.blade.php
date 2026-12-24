@extends('web.layouts.app')

@section('content')
<header class="pagina-topo">
    <div class="container">
    <div class="migalhas"><a href="{{ url('/') }}">Home</a><span>›</span>Serviços<span>›</span>Cursos e oficinas</div>
    <h1>Cursos e oficinas</h1>
    <p>Formação, arte e esporte para toda a comunidade.</p>
    </div>
</header>
<section class="secao">
      <div class="container">
        @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-warning" role="alert">{{ session('error') }}</div>
    @endif
    @forelse ($oficinas as $oficina)
        <ul class="curso-lista">
            <li class="curso">
                <div>
                    <h3>{{ $oficina->titulo }}</h3>
                    @if ($oficina->meta !== '')
                        <p class="meta">{{ $oficina->meta }}</p>
                    @endif
                    @if ($oficina->descricao)
                        <p class="desc">{{ $oficina->descricao }}</p>
                    @endif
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
                </div>
            </li>
        </ul>
    @empty
        <p class="text-muted">Em breve, novos cursos e oficinas.</p>
    @endforelse
        <p>Cursos de exemplo: mantenha só os que a APDASP oferece.</p>

      </div>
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
