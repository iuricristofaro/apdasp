<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoAssociacao extends Model
{
    protected $table = 'pedidos_associacao';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'data_nascimento',
        'cidade', 'interesse', 'aceita_estatuto', 'status',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'aceita_estatuto' => 'boolean',
    ];

    // Opções do campo "Interesse". Ajuste a lista às modalidades da APDASP.
    public const INTERESSES = [
        'Futebol',
        'Futsal',
        'Vôlei',
        'Cultura e eventos',
        'Lazer e recreação',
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