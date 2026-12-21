<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ParceiroApoiador extends Model
{
    protected $table = 'parceiros_apoiadores';

    protected $fillable = ['nome', 'logo', 'site', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenados(Builder $query): Builder
    {
        return $query->orderBy('ordem')->orderBy('nome');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }
}