<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Support\Cropper;
use App\Models\Galeria;
use App\Models\Imovel;

class Galeria extends Model
{
    use HasFactory;

    protected $fillable = [

        'imovel_id','titulo', 'descricao', 'ordem', 'imagem'
    ];

    public function imovel()
    {
        return $this->belongsTo(Imovel::class, 'imovel_id');
    }

    
}
