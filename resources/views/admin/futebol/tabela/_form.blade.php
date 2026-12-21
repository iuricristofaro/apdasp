@php
    // Linhas da grade: o que veio do formulário (se deu erro) ou o que está no banco.
    $linhas = old('times');
    $primeiraVez = $linhas === null;

    if ($primeiraVez) {
        $linhas = $campeonato->exists
            ? $campeonato->times->map(fn ($t) => [
                'id' => $t->id, 'nome' => $t->nome, 'vitorias' => $t->vitorias, 'empates' => $t->empates,
                'derrotas' => $t->derrotas, 'gols_pro' => $t->gols_pro, 'gols_contra' => $t->gols_contra,
                'ajuste_pontos' => $t->ajuste_pontos, 'destaque' => $t->destaque,
            ])->values()->all()
            : [];
    }

    $destaque = old('destaque');
    if ($primeiraVez) {
        $achado = collect($linhas)->search(fn ($l) => ! empty($l['destaque']));
        $destaque = $achado === false ? null : $achado;
    }

    $proximo = $linhas ? collect(array_keys($linhas))->map(fn ($k) => (int) $k)->max() + 1 : 0;
@endphp

<div class="card mb-3">
    <div class="card-header">Campeonato</div>
    <div class="card-body row g-3">
        <div class="col-md-7">
            <label class="form-label">Nome do campeonato</label>
            <input type="text" name="nome" maxlength="150" class="form-control @error('nome') is-invalid @enderror"
                   value="{{ old('nome', $campeonato->nome) }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2">
            <label class="form-label">Temporada</label>
            <input type="text" name="temporada" maxlength="20" class="form-control @error('temporada') is-invalid @enderror"
                   value="{{ old('temporada', $campeonato->temporada) }}">
            @error('temporada') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <input type="hidden" name="ativo" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"
                       @checked(old('ativo', $campeonato->ativo))>
                <label class="form-check-label" for="ativo">Mostrar no site</label>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Times</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-time">
            <i class="bi bi-plus-lg"></i> Adicionar time
        </button>
    </div>
    <div class="card-body pb-2">
        <p class="text-muted small mb-2">
            Digite só vitórias, empates, derrotas e gols. <strong>J, P e SG</strong> (jogos, pontos e saldo) são calculados,
            e a ordem das posições no site também. Pontos: vitória = {{ \App\Models\ClassificacaoTime::PONTOS_VITORIA }},
            empate = {{ \App\Models\ClassificacaoTime::PONTOS_EMPATE }}. Use "Ajuste" para perda ou bônus de pontos.
            O círculo marca a linha destacada (APDASP).
        </p>
        @error('times') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="grade">
            <thead>
                <tr class="text-center">
                    <th class="text-start" style="min-width:180px">Time</th>
                    <th style="width:72px">V</th>
                    <th style="width:72px">E</th>
                    <th style="width:72px">D</th>
                    <th style="width:72px">GP</th>
                    <th style="width:72px">GC</th>
                    <th style="width:80px">Ajuste</th>
                    <th style="width:50px">J</th>
                    <th style="width:50px">P</th>
                    <th style="width:50px">SG</th>
                    <th style="width:70px">Destaque</th>
                    <th style="width:50px"></th>
                </tr>
            </thead>
            <tbody id="linhas">
                @foreach ($linhas as $i => $l)
                    @include('admin.futebol.tabela._linha', ['i' => $i, 'l' => $l, 'destaque' => $destaque])
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted small" id="vazio" @if ($linhas) style="display:none" @endif>
        Nenhum time ainda. Clique em "Adicionar time".
    </div>
</div>

<template id="linha-modelo">
    @include('admin.futebol.tabela._linha', ['i' => '__I__', 'l' => [], 'destaque' => null])
</template>

<script>
    (function () {
        const PV = {{ \App\Models\ClassificacaoTime::PONTOS_VITORIA }};
        const PE = {{ \App\Models\ClassificacaoTime::PONTOS_EMPATE }};
        const corpo  = document.getElementById('linhas');
        const modelo = document.getElementById('linha-modelo').innerHTML;
        const vazio  = document.getElementById('vazio');
        let proximo  = {{ $proximo }};

        const n = (tr, campo) => parseInt(tr.querySelector('[data-campo="' + campo + '"]').value, 10) || 0;

        function recalcular(tr) {
            const j = n(tr, 'vitorias') + n(tr, 'empates') + n(tr, 'derrotas');
            const p = n(tr, 'vitorias') * PV + n(tr, 'empates') * PE + n(tr, 'ajuste_pontos');
            const sg = n(tr, 'gols_pro') - n(tr, 'gols_contra');
            tr.querySelector('.js-j').textContent  = j;
            tr.querySelector('.js-p').textContent  = p;
            tr.querySelector('.js-sg').textContent = sg;
        }

        function atualizarVazio() {
            vazio.style.display = corpo.children.length ? 'none' : '';
        }

        corpo.addEventListener('input', e => {
            if (e.target.classList.contains('js-num')) recalcular(e.target.closest('tr'));
        });

        corpo.addEventListener('click', e => {
            const botao = e.target.closest('.js-remover');
            if (botao) {
                botao.closest('tr').remove();
                atualizarVazio();
            }
        });

        document.getElementById('btn-add-time').addEventListener('click', () => {
            corpo.insertAdjacentHTML('beforeend', modelo.replaceAll('__I__', proximo++));
            const nova = corpo.lastElementChild;
            recalcular(nova);
            atualizarVazio();
            nova.querySelector('input[type="text"]').focus();
        });

        Array.from(corpo.children).forEach(recalcular);
    })();
</script>
