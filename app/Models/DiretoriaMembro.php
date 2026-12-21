<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DiretoriaMembro extends Model
{
    protected $table = 'diretoria_membros';

    protected $fillable = ['nome', 'cargo', 'mandato', 'foto', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenados(Builder $query): Builder
    {
        return $query->orderBy('ordem')->orderBy('id');
    }

    // Letra do círculo quando não há foto (primeira letra do cargo).
    public function getInicialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->cargo, 0, 1));
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}