<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuemSomos extends Model
{
    protected $table = 'quem_somos';

    protected $fillable = [
        'titulo', 'subtitulo', 'titulo_secao', 'texto_fundacao', 'texto_atual',
        'missao', 'visao', 'valores', 'cta_titulo', 'cta_botao', 'cta_url', 'ativo'
    ];

    protected $casts = ['ativo' => 'boolean'];

    // A página exibida no site: a ativa mais recente.
    public static function publicada(): ?self
    {
        return static::where('ativo', true)->latest('updated_at')->first();
    }

    // Sempre devolve o único registro; cria com os textos atuais se não existir.
    public static function atual(): self
    {
        return static::first() ?? static::create([
            'titulo'         => 'Quem somos',
            'subtitulo'      => 'Conheça a associação que une esporte, cultura e lazer na comunidade surda de São Paulo.',
            'titulo_secao'   => 'Nossa associação',
            'texto_fundacao' => 'A APDASP – Associação Paulista Desportiva, Cultural, Lazer e Recreação de Deficientes Auditivos – foi fundada em 04/09/1993, em São Paulo.',
            'texto_atual'    => 'Escreva aqui um texto curto sobre o que a associação faz hoje.',
            'missao'         => 'Texto da missão da associação.',
            'visao'          => 'Texto da visão da associação.',
            'valores'        => 'Inclusão, respeito, comunicação visual, esporte e cultura.',
            'cta_titulo'     => 'Faça parte da APDASP',
            'cta_botao'      => 'Associe-se',
            'cta_url'        => '/associe-se',
        ]);
    }
}
