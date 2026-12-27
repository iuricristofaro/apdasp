<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CulturaAtividade extends Model
{
    protected $table = 'cultura_atividades';

    public const CATEGORIAS = [
        'cultura'   => 'Cultura',
        'lazer'     => 'Lazer',
        'recreacao' => 'Recreação',
    ];

    private const MESES = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

    protected $fillable = ['titulo', 'categoria', 'data', 'hora', 'local', 'descricao', 'ativo'];

    protected $casts = [
        'data'  => 'date',
        'ativo' => 'boolean',
    ];

    public function scopeAtivas($q)
    {
        return $q->where('ativo', true);
    }

    // De hoje em diante, a mais próxima primeiro.
    public function scopeProximas($q)
    {
        return $q->whereDate('data', '>=', today())->orderBy('data')->orderBy('hora');
    }

    public function getCategoriaNomeAttribute(): string
    {
        return self::CATEGORIAS[$this->categoria] ?? ucfirst((string) $this->categoria);
    }

    public function getDiaAttribute(): string
    {
        return $this->data->format('d');
    }

    public function getMesAttribute(): string
    {
        return self::MESES[$this->data->month - 1];
    }

    // "10h · Sede da associação"
    public function getDetalheAttribute(): string
    {
        $hora = null;

        if ($this->hora) {
            [$h, $m] = array_pad(explode(':', $this->hora), 2, '00');
            $hora = ((int) $m === 0) ? ((int) $h) . 'h' : ((int) $h) . 'h' . $m;
        }

        return implode(' · ', array_filter([$hora, $this->local ?: 'Local a definir']));
    }

    public function getPassouAttribute(): bool
    {
        return $this->data->lt(today());
    }
}
