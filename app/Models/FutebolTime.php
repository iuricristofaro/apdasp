<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FutebolTime extends Model
{
    protected $table = 'futebol_times';

    protected $fillable = [
        'futebol_campeonato_id', 'nome', 'vitorias', 'empates', 'derrotas',
        'gols_pro', 'gols_contra', 'ajuste_pontos', 'destaque',
    ];

    protected $casts = [
        'vitorias'      => 'integer',
        'empates'       => 'integer',
        'derrotas'      => 'integer',
        'gols_pro'      => 'integer',
        'gols_contra'   => 'integer',
        'ajuste_pontos' => 'integer',
        'destaque'      => 'boolean',
    ];

    // Regra de pontuação: troque aqui se o regulamento do campeonato for diferente.
    public const PONTOS_VITORIA = 3;
    public const PONTOS_EMPATE  = 1;

    public function campeonato(): BelongsTo
    {
        return $this->belongsTo(FutebolCampeonato::class, 'futebol_campeonato_id');
    }

    // J = jogos
    public function getJogosAttribute(): int
    {
        return $this->vitorias + $this->empates + $this->derrotas;
    }

    // P = pontos (inclui o ajuste de pontos, se houver)
    public function getPontosAttribute(): int
    {
        return $this->vitorias * self::PONTOS_VITORIA
             + $this->empates * self::PONTOS_EMPATE
             + $this->ajuste_pontos;
    }

    // SG = saldo de gols
    public function getSaldoAttribute(): int
    {
        return $this->gols_pro - $this->gols_contra;
    }
}
