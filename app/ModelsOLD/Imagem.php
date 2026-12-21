<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Arquivo;

class Imagem extends Model
{
    use HasFactory;

    protected $table = "imagens";

    protected $fillable = [
        "titulo", "descricao", "deletado",
    ];

    public function arquivos()
    {
      return $this->hasMany(Arquivo::class);
    }

    public function pequenaUrl()
    {
      $url = asset($this->arquivos()->where('tamanho','=','P')->first()->url);
      return $url;
    }

    public function galeriaUrl()
    {
      $url = asset($this->arquivos()->where('tamanho','=','G')->first()->url);
      return $url;
    }

    public function slideUrl()
    {
      $url = asset($this->arquivos()->where('tamanho','=','S')->first()->url);
      return $url;
    }


}
