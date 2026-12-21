<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FutebolCategoria extends Model
{
    protected $table = 'futebol_categorias';

    protected $fillable = [
        'nome', 'descricao', 'treino_horario', 'treino_local', 'ordem', 'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    public function scopeOrdenados($q)
    {
        return $q->orderBy('ordem')->orderBy('nome');
    }

    // "Quartas, 19h às 21h · Sede da APDASP"; null se nada foi preenchido
    public function getTreinosAttribute(): ?string
    {
        $texto = implode(' · ', array_filter([$this->treino_horario, $this->treino_local]));

        return $texto !== '' ? $texto : null;
    }
}
