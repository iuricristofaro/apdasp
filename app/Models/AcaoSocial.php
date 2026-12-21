<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AcaoSocial extends Model
{
    protected $table = 'acoes_sociais';

    protected $fillable = ['titulo', 'descricao', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivas(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenadas(Builder $query): Builder
    {
        return $query->orderBy('ordem')->orderBy('id');
    }
}