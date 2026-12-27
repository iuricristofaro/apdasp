<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EsporteCampeonato extends Model
{
    protected $table = 'esporte_campeonatos';

    private const MESES = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

    protected $fillable = [
        'titulo', 'esporte_modalidade_id', 'data', 'hora', 'local', 'descricao', 'ativo',
    ];

    protected $casts = [
        'data'  => 'date',
        'ativo' => 'boolean',
    ];

    public function modalidade(): BelongsTo
    {
        return $this->belongsTo(EsporteModalidade::class, 'esporte_modalidade_id');
    }

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    // De hoje em diante, o mais próximo primeiro.
    public function scopeProximos($q)
    {
        return $q->whereDate('data', '>=', today())->orderBy('data')->orderBy('hora');
    }

    public function getDiaAttribute(): string
    {
        return $this->data->format('d');
    }

    public function getMesAttribute(): string
    {
        return self::MESES[$this->data->month - 1];
    }

    public function getPassouAttribute(): bool
    {
        return $this->data->lt(today());
    }

    // "14h · Campo da APDASP"  (sem local: "14h · A definir")
    public function getDetalheAttribute(): string
    {
        $hora = null;

        if ($this->hora) {
            [$h, $m] = array_pad(explode(':', $this->hora), 2, '00');
            $hora = ((int) $m === 0) ? ((int) $h) . 'h' : ((int) $h) . 'h' . $m;
        }

        return implode(' · ', array_filter([$hora, $this->local ?: 'A definir']));
    }
}
