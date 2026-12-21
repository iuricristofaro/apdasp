<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventoCalendario extends Model
{
    public const CATEGORIAS = [
        'futebol'    => 'Futebol',
        'social'     => 'Social',
        'cultura'    => 'Cultura e lazer',
        'associacao' => 'Associação',
    ];

    protected $table = 'eventos_calendario';

    protected $fillable = [
        'titulo', 'categoria', 'data_inicio', 'data_fim', 'horario', 'local', 'descricao', 'ativo',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim'    => 'date',
        'ativo'       => 'boolean',
    ];

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    // Eventos que tocam o intervalo [de, ate] (datas Y-m-d)
    public function scopeNoPeriodo($q, string $de, string $ate)
    {
        return $q->whereDate('data_inicio', '<=', $ate)
            ->where(function ($w) use ($de) {
                $w->whereDate('data_fim', '>=', $de)
                  ->orWhere(function ($x) use ($de) {
                      $x->whereNull('data_fim')->whereDate('data_inicio', '>=', $de);
                  });
            });
    }

    public function getCategoriaRotuloAttribute(): string
    {
        return self::CATEGORIAS[$this->categoria] ?? ucfirst((string) $this->categoria);
    }

    // "18h" / "9h30"; null se não houver horário
    public function getHorarioFormatadoAttribute(): ?string
    {
        if (! $this->horario) {
            return null;
        }

        [$h, $m] = array_map('intval', explode(':', substr($this->horario, 0, 5)));

        return $m === 0 ? "{$h}h" : sprintf('%dh%02d', $h, $m);
    }

    // "18h · Local a definir"
    public function getDetalheAttribute(): string
    {
        return implode(' · ', array_filter([$this->horario_formatado, $this->local ?: 'Local a definir']));
    }

    // "06/12" ou "06/12 a 08/12"
    public function getPeriodoAttribute(): string
    {
        $ini = $this->data_inicio->format('d/m');

        return $this->data_fim && $this->data_fim->ne($this->data_inicio)
            ? $ini . ' a ' . $this->data_fim->format('d/m')
            : $ini;
    }
}
