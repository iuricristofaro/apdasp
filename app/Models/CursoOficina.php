<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CursoOficina extends Model
{
    protected $table = 'cursos_oficinas';

    protected $fillable = [
        'titulo', 'descricao', 'dia_horario', 'local', 'vagas',
        'inscricoes_abertas', 'ordem', 'ativo',
    ];

    protected $casts = [
        'vagas'              => 'integer',
        'inscricoes_abertas' => 'boolean',
        'ativo'              => 'boolean',
    ];

    public function inscricoes(): HasMany
    {
        return $this->hasMany(InscricaoCurso::class, 'curso_oficina_id');
    }

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    public function scopeOrdenados($q)
    {
        return $q->orderBy('ordem')->orderBy('titulo');
    }

    // Quantidade de inscritos (usa withCount('inscricoes') quando disponível, para não repetir consulta).
    public function getTotalInscritosAttribute(): int
    {
        return array_key_exists('inscricoes_count', $this->attributes)
            ? (int) $this->attributes['inscricoes_count']
            : $this->inscricoes()->count();
    }

    // null = sem limite de vagas
    public function getVagasRestantesAttribute(): ?int
    {
        if ($this->vagas === null) {
            return null;
        }

        return max(0, $this->vagas - $this->total_inscritos);
    }

    public function getEsgotadoAttribute(): bool
    {
        return $this->vagas_restantes === 0;
    }

    public function getAceitaInscricaoAttribute(): bool
    {
        return $this->ativo && $this->inscricoes_abertas && ! $this->esgotado;
    }

    public function getVagasTextoAttribute(): ?string
    {
        $r = $this->vagas_restantes;

        return match (true) {
            $r === null => null,
            $r === 0    => 'Vagas esgotadas',
            $r === 1    => '1 vaga',
            default     => $r . ' vagas',
        };
    }

    // "Sábados, 14h às 16h · Sede da APDASP · 12 vagas"
    public function getMetaAttribute(): string
    {
        return implode(' · ', array_filter([$this->dia_horario, $this->local, $this->vagas_texto]));
    }
}
