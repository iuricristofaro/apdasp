@extends('web.layouts.app')

@section('content')
<style>
    .curso-item { display: flex; align-items: center; justify-content: space-between; gap: 1rem;
                  background: #fff; border: 1px solid #d9dee8; border-left: 6px solid #ffe600;
                  border-radius: 8px; padding: 1rem 1.25rem; margin-bottom: .9rem; }
    .curso-item h3 { font-size: 1.15rem; margin: 0 0 .25rem; color: #0b2f63; }
    .curso-item .meta { color: #55607a; font-size: .95rem; margin: 0; }
    .curso-item .desc { margin: .35rem 0 0; font-size: .95rem; }

    .btn-inscrever { background: #1557a8; color: #fff; border: 0; border-radius: 6px; padding: .7rem 1.2rem;
                     font: inherit; font-weight: 700; white-space: nowrap; cursor: pointer; }
    .btn-inscrever:hover, .btn-inscrever:focus-visible { background: #0f4488; }
    .btn-inscrever:focus-visible { outline: 3px solid #ffe600; outline-offset: 2px; }
    .btn-inscrever[disabled] { background: #9aa5b8; cursor: not-allowed; }
    .btn-sec { background: #fff; color: #1557a8; border: 2px solid #1557a8; border-radius: 6px; padding: .6rem 1.1rem;
               font: inherit; font-weight: 700; cursor: pointer; }
    .btn-sec:hover, .btn-sec:focus-visible { background: #eef3fa; }

    .aviso { border-radius: 8px; padding: .9rem 1.1rem; margin: 0 0 1.2rem; font-weight: 600; }
    .aviso-ok { background: #e6f4ea; border: 1px solid #9ad0a8; color: #14532d; }
    .aviso-erro { background: #fff4d6; border: 1px solid #e6c15a; color: #6b4e00; }

    dialog.inscricao { position: fixed; inset: 0; margin: auto; border: 0; border-radius: 10px; padding: 1.5rem;
                       width: min(520px, 94vw); max-height: 94vh; overflow-y: auto; background: #fff; color: #1a2233; }
    dialog.inscricao::backdrop { background: rgba(11, 47, 99, .65); }
    .insc-titulo { font-size: 1.5rem; font-weight: 800; color: #0b2f63; margin: 0 0 .2rem; }
    .insc-curso { margin: 0 0 1.1rem; color: #55607a; font-weight: 600; }
    .insc-campo { margin: 0 0 1rem; }
    .insc-campo label { display: block; font-weight: 700; margin: 0 0 .3rem; }
    .insc-campo label small { font-weight: 400; color: #55607a; }
    .insc-campo input, .insc-campo textarea { width: 100%; box-sizing: border-box; font: inherit; padding: .65rem .75rem;
                                              border: 1px solid #9aa5b8; border-radius: 6px; background: #fff; color: inherit; }
    .insc-campo input:focus, .insc-campo textarea:focus { outline: 3px solid #ffe600; border-color: #0b2f63; }
    .insc-campo .invalido { border-color: #b42318; }
    .insc-erro { color: #b42318; font-size: .9rem; margin: .3rem 0 0; }
    .insc-duas { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .insc-lgpd { font-size: .85rem; color: #55607a; margin: 0 0 1.1rem; }
    .insc-botoes { display: flex; gap: .6rem; justify-content: flex-end; flex-wrap: wrap; }

    @media (max-width: 600px) {
        .curso-item { flex-direction: column; align-items: stretch; }
        .insc-duas { grid-template-columns: 1fr; }
    }
</style>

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
        <div class="aviso aviso-ok" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="aviso aviso-erro" role="alert">{{ session('error') }}</div>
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
                        data-action="{{ route('cursos-e-oficinas.inscrever', $oficina) }}">
                    Quero me inscrever
                </button>
            @else
                <button type="button" class="btn-inscrever" disabled>
                    {{ $oficina->esgotado ? 'Vagas esgotadas' : 'Inscrições encerradas' }}
                </button>
            @endif
        </article>
    @empty
        <p>Em breve, novos cursos e oficinas.</p>
    @endforelse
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

        <h2 class="insc-titulo" id="dlg-titulo">Inscrição</h2>
        <p class="insc-curso" id="dlg-curso"></p>

        <div class="insc-campo">
            <label for="i-nome">Nome completo</label>
            <input type="text" id="i-nome" name="nome" value="{{ old('nome') }}" autocomplete="name"
                   class="@error('nome') invalido @enderror">
            @error('nome') <p class="insc-erro">{{ $message }}</p> @enderror
        </div>

        <div class="insc-duas">
            <div class="insc-campo">
                <label for="i-email">E-mail</label>
                <input type="email" id="i-email" name="email" value="{{ old('email') }}" autocomplete="email"
                       class="@error('email') invalido @enderror">
                @error('email') <p class="insc-erro">{{ $message }}</p> @enderror
            </div>
            <div class="insc-campo">
                <label for="i-whatsapp">WhatsApp <small>(mensagem)</small></label>
                <input type="tel" id="i-whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                       placeholder="(11) 99999-9999" inputmode="numeric" autocomplete="tel"
                       class="@error('whatsapp') invalido @enderror">
                @error('whatsapp') <p class="insc-erro">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="insc-campo">
            <label for="i-mensagem">Mensagem <small>(opcional)</small></label>
            <textarea id="i-mensagem" name="mensagem" rows="3" maxlength="500"
                      class="@error('mensagem') invalido @enderror">{{ old('mensagem') }}</textarea>
            @error('mensagem') <p class="insc-erro">{{ $message }}</p> @enderror
        </div>

        <p class="insc-lgpd">Usamos os dados enviados só para falar com você sobre o curso.</p>

        <div class="insc-botoes">
            <button type="button" class="btn-sec" id="dlg-fechar">Cancelar</button>
            <button type="submit" class="btn-inscrever">Enviar inscrição</button>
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
