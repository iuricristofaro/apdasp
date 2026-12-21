{{-- Uma linha da grade de times. $i = índice da linha, $l = dados (array), $destaque = índice destacado --}}
<tr>
    <td>
        <input type="hidden" name="times[{{ $i }}][id]" value="{{ $l['id'] ?? '' }}">
        <input type="text" name="times[{{ $i }}][nome]" maxlength="100" placeholder="Nome do time"
               class="form-control form-control-sm @error("times.$i.nome") is-invalid @enderror"
               value="{{ $l['nome'] ?? '' }}">
        @error("times.$i.nome") <div class="invalid-feedback">{{ $message }}</div> @enderror
    </td>
    @foreach (['vitorias', 'empates', 'derrotas', 'gols_pro', 'gols_contra'] as $campo)
        <td>
            <input type="number" min="0" max="999" name="times[{{ $i }}][{{ $campo }}]" data-campo="{{ $campo }}"
                   class="form-control form-control-sm text-center js-num @error("times.$i.$campo") is-invalid @enderror"
                   value="{{ $l[$campo] ?? 0 }}">
        </td>
    @endforeach
    <td>
        <input type="number" min="-99" max="99" name="times[{{ $i }}][ajuste_pontos]" data-campo="ajuste_pontos"
               class="form-control form-control-sm text-center js-num" value="{{ $l['ajuste_pontos'] ?? 0 }}"
               title="Perda ou bônus de pontos (ex.: -3)">
    </td>
    <td class="text-center text-muted js-j">0</td>
    <td class="text-center fw-bold js-p">0</td>
    <td class="text-center text-muted js-sg">0</td>
    <td class="text-center">
        <input type="radio" class="form-check-input" name="destaque" value="{{ $i }}"
               @checked((string) $destaque === (string) $i && $destaque !== null) title="Destacar na tabela">
    </td>
    <td class="text-end">
        <button type="button" class="btn btn-sm btn-outline-danger js-remover" title="Remover time">
            <i class="bi bi-x-lg"></i>
        </button>
    </td>
</tr>
