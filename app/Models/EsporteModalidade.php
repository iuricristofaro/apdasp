<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EsporteModalidade extends Model
{
    protected $table = 'esporte_modalidades';

    protected $fillable = [
        'nome', 'descricao', 'treino_dia_horario', 'treino_local', 'ordem', 'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];

    public function scopeAtivas($q)
    {
        return $q->where('ativo', true);
    }

    public function scopeOrdenadas($q)
    {
        return $q->orderBy('ordem')->orderBy('nome');
    }

    // "Treinos: Sábados, 9h às 11h · Quadra da sede". Vazio quando não há dia nem local.
    public function getTreinosAttribute(): string
    {
        $partes = array_filter([$this->treino_dia_horario, $this->treino_local]);

        return $partes ? 'Treinos: ' . implode(' · ', $partes) : '';
    }
}
