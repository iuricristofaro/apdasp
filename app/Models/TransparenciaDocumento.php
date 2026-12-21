<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TransparenciaDocumento extends Model
{
    protected $table = 'transparencia_documentos';

    protected $fillable = ['titulo', 'ano', 'arquivo', 'nome_original', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    // Anos mais recentes primeiro; dentro do ano, por título.
    public function scopeOrdenados(Builder $query): Builder
    {
        return $query->orderByDesc('ano')->orderBy('titulo');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->arquivo);
    }
}