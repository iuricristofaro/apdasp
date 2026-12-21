<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AtividadeCultural extends Model
{
    protected $table = 'atividades_culturais';

    protected $fillable = ['titulo', 'categoria', 'data', 'hora', 'local', 'descricao', 'ativo'];

    protected $casts = [
        'data'  => 'date',
        'ativo' => 'boolean',
    ];

    public const CATEGORIAS = ['Cultura', 'Lazer', 'Recreação'];

    private const MESES = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

    public function scopeAtivas(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeProximas(Builder $query): Builder
    {
        return $query->whereDate('data', '>=', today())->orderBy('data')->orderBy('hora');
    }

    // Dia do cartão: "29"
    public function getDiaAttribute(): string
    {
        return $this->data->format('d');
    }

    // Mês abreviado do cartão: "NOV"
    public function getMesAbrevAttribute(): string
    {
        return self::MESES[$this->data->month - 1];
    }

    // "10h" ou "18h30"
    public function getHoraFormatadaAttribute(): ?string
    {
        if (! $this->hora) {
            return null;
        }

        [$h, $m] = explode(':', $this->hora);

        return (int) $h . 'h' . ($m === '00' ? '' : $m);
    }

    // "10h · Sede da associação"
    public function getDetalheAttribute(): string
    {
        return collect([$this->hora_formatada, $this->local])->filter()->implode(' · ');
    }

    // Classe da faixa lateral: Lazer fica amarelo, as demais azul
    public function getCorClasseAttribute(): string
    {
        return $this->categoria === 'Lazer' ? 'cat-lazer' : 'cat-azul';
    }
}