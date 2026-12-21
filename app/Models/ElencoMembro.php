<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ElencoMembro extends Model
{
    protected $table = 'elenco_membros';

    protected $fillable = [
        'nome', 'numero', 'posicao', 'funcao', 'foto', 'foto_mini', 'ordem', 'ativo',
    ];

    protected $casts = [
        'numero' => 'integer',
        'ordem'  => 'integer',
        'ativo'  => 'boolean',
    ];

    // Na ordem em que as seções aparecem no site. A chave é o valor gravado; o valor é o título da seção.
    public const POSICOES = [
        'Goleiro'         => 'Goleiros',
        'Defensor'        => 'Defensores',
        'Meio-campista'   => 'Meio-campistas',
        'Atacante'        => 'Atacantes',
        'Comissão técnica' => 'Comissão técnica',
    ];

    public const COMISSAO = 'Comissão técnica';

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    // Dentro de cada seção: ordem manual, depois número da camisa (sem número por último) e nome.
    public function scopeOrdenados($q)
    {
        return $q->orderBy('ordem')
            ->orderByRaw('numero IS NULL')
            ->orderBy('numero')
            ->orderBy('nome');
    }

    // Texto pequeno abaixo do nome: a função (comissão técnica) ou a posição.
    public function getRotuloAttribute(): string
    {
        return $this->funcao ?: $this->posicao;
    }

    public function getInicialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->nome, 0, 1));
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function getMiniUrlAttribute(): ?string
    {
        $caminho = $this->foto_mini ?: $this->foto;

        return $caminho ? Storage::disk('public')->url($caminho) : null;
    }
}
