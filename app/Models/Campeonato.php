<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campeonato extends Model
{
    protected $table = 'campeonatos';

    protected $fillable = ['nome', 'modalidade', 'data', 'hora', 'local', 'ativo'];

    protected $casts = ['ativo' => 'boolean', 'data' => 'date'];

    public const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    public function getDiaAttribute(): ?string
    {
        return $this->data?->format('d');
    }

    public function getMesAbrevAttribute(): ?string
    {
        return $this->data ? mb_strtoupper(mb_substr(self::MESES[$this->data->month - 1], 0, 3)) : null;
    }
}
