<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FotoGaleria extends Model
{
    protected $table = 'galeria_fotos';

    protected $fillable = ['legenda', 'categoria', 'imagem', 'miniatura', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    // Categorias dos botões de filtro (a opção "Todas" já existe na página).
    public const CATEGORIAS = ['Futebol', 'Eventos', 'Ações sociais', 'Festas'];

    public function scopeAtivas(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    // Ordem manual primeiro; dentro dela, as fotos mais novas antes.
    public function scopeOrdenadas(Builder $query): Builder
    {
        return $query->orderBy('ordem')->orderByDesc('id');
    }

    public function getImagemUrlAttribute(): string
    {
        return asset('storage/' . $this->imagem);
    }

    public function getMiniaturaUrlAttribute(): string
    {
        return asset('storage/' . $this->miniatura);
    }
}
