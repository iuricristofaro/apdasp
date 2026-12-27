<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EsporteResultado extends Model
{
    protected $table = 'esporte_resultados';

    // Nome da associação, usado para dizer se foi vitória, empate ou derrota dela.
    public const NOSSO_TIME = 'APDASP';

    protected $fillable = [
        'data', 'competicao', 'esporte_modalidade_id',
        'mandante', 'gols_mandante', 'visitante', 'gols_visitante', 'ativo',
    ];

    protected $casts = [
        'data'           => 'date',
        'gols_mandante'  => 'integer',
        'gols_visitante' => 'integer',
        'ativo'          => 'boolean',
    ];

    public function modalidade(): BelongsTo
    {
        return $this->belongsTo(EsporteModalidade::class, 'esporte_modalidade_id');
    }

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    // Mais recentes primeiro.
    public function scopeRecentes($q)
    {
        return $q->orderByDesc('data')->orderByDesc('id');
    }

    // "2 x 1"
    public function getPlacarAttribute(): string
    {
        return $this->gols_mandante . ' x ' . $this->gols_visitante;
    }

    private function ehNosso(string $nome): bool
    {
        return mb_stripos($nome, self::NOSSO_TIME) !== false;
    }

    // Vitória, Empate ou Derrota da APDASP. Vazio quando a APDASP não jogou (ou jogou contra ela mesma).
    public function getResultadoAttribute(): ?string
    {
        $mandanteNosso  = $this->ehNosso($this->mandante);
        $visitanteNosso = $this->ehNosso($this->visitante);

        if ($mandanteNosso === $visitanteNosso) {
            return null;
        }

        if ($this->gols_mandante === $this->gols_visitante) {
            return 'Empate';
        }

        $mandanteVenceu = $this->gols_mandante > $this->gols_visitante;

        return ($mandanteNosso === $mandanteVenceu) ? 'Vitória' : 'Derrota';
    }
}
