<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voluntario extends Model
{
    protected $table = 'voluntarios';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'area_interesse', 'disponibilidade', 'status',
    ];

    // Opções do campo "Área de interesse". Ajuste conforme as ações da APDASP.
    public const AREAS = [
        'Eventos',
        'Ações sociais',
        'Libras (interpretação e ensino)',
        'Fotografia, vídeo e comunicação',
        'Arrecadação e parcerias',
        'Outros',
    ];

    public function getWhatsappLinkAttribute(): string
    {
        $numero = preg_replace('/\D/', '', $this->whatsapp);

        if (strlen($numero) <= 11) {
            $numero = '55' . $numero;
        }

        return 'https://wa.me/' . $numero;
    }
}