<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    protected $table = 'resultados';

    protected $fillable = ['competicao', 'data', 'mandante', 'placar', 'visitante', 'resultado', 'ativo'];

    protected $casts = ['ativo' => 'boolean', 'data' => 'date'];

    public const RESULTADOS = ['V' => 'Vitória', 'E' => 'Empate', 'D' => 'Derrota'];
}
