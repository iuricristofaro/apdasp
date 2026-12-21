<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FutebolJogo extends Model
{
    protected $table = 'futebol_jogos';

    protected $fillable = [
        'data_jogo', 'horario', 'competicao', 'adversario', 'mando', 'local',
        'situacao', 'gols_apdasp', 'gols_adversario',
    ];

    protected $casts = [
        'data_jogo'       => 'date',
        'gols_apdasp'     => 'integer',
        'gols_adversario' => 'integer',
    ];

    public const SITUACOES = [
        'agendado'  => 'Agendado',
        'realizado' => 'Realizado',
        'adiado'    => 'Adiado',
        'cancelado' => 'Cancelado',
    ];

    public const MANDOS = [
        'casa' => 'Em casa (APDASP é mandante)',
        'fora' => 'Fora (APDASP é visitante)',
    ];

    // Sugestões para o campo "Competição" (o campo aceita qualquer texto).
    public const COMPETICOES = ['Campeonato', 'Amistoso', 'Copa', 'Torneio'];

    private const MESES = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

    /* ------------------------------ escopos ------------------------------ */

    // Próximos jogos: agendados ou adiados, de hoje em diante, do mais perto ao mais longe.
    public function scopeProximos($q)
    {
        return $q->whereIn('situacao', ['agendado', 'adiado'])
            ->whereDate('data_jogo', '>=', now()->toDateString())
            ->orderBy('data_jogo')
            ->orderBy('horario');
    }

    // Resultados: jogos realizados com placar, do mais recente ao mais antigo.
    public function scopeResultados($q)
    {
        return $q->where('situacao', 'realizado')
            ->whereNotNull('gols_apdasp')
            ->whereNotNull('gols_adversario')
            ->orderByDesc('data_jogo')
            ->orderByDesc('horario');
    }

    /* ----------------------------- acessores ----------------------------- */

    public function getEmCasaAttribute(): bool
    {
        return $this->mando !== 'fora';
    }

    public function getMandanteAttribute(): string
    {
        return $this->em_casa ? 'APDASP' : $this->adversario;
    }

    public function getVisitanteAttribute(): string
    {
        return $this->em_casa ? $this->adversario : 'APDASP';
    }

    // "APDASP x Time adversário" ou "Time adversário x APDASP"
    public function getConfrontoAttribute(): string
    {
        return $this->mandante . ' x ' . $this->visitante;
    }

    // Placar na ordem mandante x visitante, como na tabela: "2 x 1"
    public function getPlacarAttribute(): ?string
    {
        if ($this->gols_apdasp === null || $this->gols_adversario === null) {
            return null;
        }

        return $this->em_casa
            ? $this->gols_apdasp . ' x ' . $this->gols_adversario
            : $this->gols_adversario . ' x ' . $this->gols_apdasp;
    }

    // V, E ou D (do ponto de vista da APDASP)
    public function getResultadoAttribute(): ?string
    {
        if ($this->gols_apdasp === null || $this->gols_adversario === null) {
            return null;
        }

        return match (true) {
            $this->gols_apdasp > $this->gols_adversario => 'V',
            $this->gols_apdasp < $this->gols_adversario => 'D',
            default                                     => 'E',
        };
    }

    public function getDiaAttribute(): string
    {
        return $this->data_jogo->format('d');
    }

    public function getMesAbrevAttribute(): string
    {
        return self::MESES[(int) $this->data_jogo->format('n') - 1];
    }

    // "14h" ou "14h30"; vazio quando o horário não foi definido
    public function getHorarioFormatadoAttribute(): ?string
    {
        if (! $this->horario) {
            return null;
        }

        [$h, $m] = array_map('intval', explode(':', substr((string) $this->horario, 0, 5)));

        return $m === 0 ? "{$h}h" : sprintf('%dh%02d', $h, $m);
    }

    // "14h · Campo do adversário"
    public function getDetalheAttribute(): string
    {
        return implode(' · ', array_filter([$this->horario_formatado, $this->local]));
    }

    public function getSituacaoRotuloAttribute(): string
    {
        return self::SITUACOES[$this->situacao] ?? $this->situacao;
    }

    // Jogo que já passou mas ainda está "agendado": falta lançar o placar.
    public function getPrecisaPlacarAttribute(): bool
    {
        return $this->situacao === 'agendado' && $this->data_jogo->lt(now()->startOfDay());
    }
}
