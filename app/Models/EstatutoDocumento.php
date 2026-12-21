<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstatutoDocumento extends Model
{
    protected $table = 'estatuto_documentos';

    protected $fillable = ['arquivo', 'nome_original'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->arquivo);
    }
}