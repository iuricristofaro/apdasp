<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EsporteAtleta extends Model
{
    protected $table = 'esporte_atletas';

    protected $fillable = [
        'nome', 'esporte_modalidade_id', 'foto', 'foto_mini', 'ordem', 'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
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

    // Ordem manual; depois por nome.
    public function scopeOrdenados($q)
    {
        return $q->orderBy('ordem')->orderBy('nome');
    }

    public function getInicialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->nome, 0, 1));
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function getMiniUrlAttribute(): ?string
    {
        $caminho = $this->foto_mini ?: $this->foto;

        return $caminho ? Storage::disk('public')->url($caminho) : null;
    }
}
