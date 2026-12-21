<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atleta extends Model
{
    protected $table = 'atletas';

    protected $fillable = ['nome', 'modalidade', 'foto', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];
}
