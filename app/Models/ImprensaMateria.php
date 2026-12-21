<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ImprensaMateria extends Model
{
    protected $table = 'imprensa_materias';

    protected $fillable = ['titulo', 'veiculo', 'data', 'url', 'ativo'];

    protected $casts = [
        'data'  => 'date',
        'ativo' => 'boolean',
    ];

    public const VEICULOS = ['Jornal / site', 'Rádio / TV', 'Revista', 'Outros'];

    public function scopeAtivas(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderByDesc('data')->orderByDesc('id');
    }
}
