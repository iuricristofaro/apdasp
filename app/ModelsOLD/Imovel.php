<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Galeria;

class Imovel extends Model
{
    use HasFactory;

    //Definindo nome da tabela
    protected $table = "imoveis";

    protected $fillable = [

        'titulo', 'descricao', 'ordem', 'imagem'
    ];

    public function galeria()
    {
        return $this->hasMany(Galeria::class, 'imovel_id');
    }
}
