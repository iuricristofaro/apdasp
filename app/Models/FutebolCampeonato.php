<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class FutebolCampeonato extends Model
{
    protected $table = 'futebol_campeonatos';

    protected $fillable = ['nome', 'temporada', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function times(): HasMany
    {
        return $this->hasMany(FutebolTime::class, 'futebol_campeonato_id')->orderBy('nome');
    }

    // O campeonato mostrado no site (o ativo mais recente).
    public static function publicado(): ?self
    {
        return static::where('ativo', true)->latest('updated_at')->first();
    }

    /**
     * Times na ordem da tabela. Desempate: pontos, vitórias, saldo de gols,
     * gols pró e, por fim, ordem alfabética. Troque a ordem aqui se o regulamento pedir outra.
     */
    public function classificacao(): Collection
    {
        return $this->times
            ->sort(function (FutebolTime $a, FutebolTime $b) {
                return [$b->pontos, $b->vitorias, $b->saldo, $b->gols_pro]
                    <=> [$a->pontos, $a->vitorias, $a->saldo, $a->gols_pro]
                    ?: strcasecmp($a->nome, $b->nome);
            })
            ->values();
    }
}
