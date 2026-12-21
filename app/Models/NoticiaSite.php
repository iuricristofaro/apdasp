<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NoticiaSite extends Model
{
    protected $table = 'noticias_site';

    protected $fillable = [
        'titulo', 'slug', 'resumo', 'conteudo', 'capa', 'capa_mini', 'data_publicacao', 'ativo',
    ];

    protected $casts = [
        'data_publicacao' => 'date',
        'ativo'           => 'boolean',
    ];

    // O endereço amigável é criado uma vez, ao cadastrar, e não muda se o título for editado
    // (assim os links já compartilhados continuam funcionando).
    protected static function booted(): void
    {
        static::creating(function (self $noticia) {
            if (! $noticia->slug) {
                $noticia->slug = self::gerarSlug($noticia->titulo);
            }
        });
    }

    public static function gerarSlug(string $titulo): string
    {
        $base  = Str::slug(Str::limit($titulo, 80, '')) ?: 'noticia';
        $slug  = $base;
        $conta = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $conta++;
        }

        return $slug;
    }

    // Visível no site: ativa e com data de publicação de hoje ou anterior
    // (uma data futura deixa a notícia "agendada").
    public function scopePublicadas(Builder $query): Builder
    {
        return $query->where('ativo', true)->whereDate('data_publicacao', '<=', today());
    }

    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderByDesc('data_publicacao')->orderByDesc('id');
    }

    public function getPublicadaAttribute(): bool
    {
        return $this->ativo && $this->data_publicacao->lte(today());
    }

    public function getCapaUrlAttribute(): ?string
    {
        return $this->capa ? asset('storage/' . $this->capa) : null;
    }

    public function getCapaMiniUrlAttribute(): ?string
    {
        return $this->capa_mini ? asset('storage/' . $this->capa_mini) : null;
    }
}
