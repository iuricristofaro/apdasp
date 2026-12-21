<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InscricaoCurso extends Model
{
    protected $table = 'inscricoes_cursos';

    protected $fillable = ['curso_oficina_id', 'nome', 'email', 'whatsapp', 'mensagem'];

    public function curso(): BelongsTo
    {
        return $this->belongsTo(CursoOficina::class, 'curso_oficina_id');
    }

    // (11) 99999-9999
    public function getWhatsappFormatadoAttribute(): ?string
    {
        $n = preg_replace('/\D/', '', (string) $this->whatsapp);

        return match (strlen($n)) {
            11      => sprintf('(%s) %s-%s', substr($n, 0, 2), substr($n, 2, 5), substr($n, 7)),
            10      => sprintf('(%s) %s-%s', substr($n, 0, 2), substr($n, 2, 4), substr($n, 6)),
            default => $this->whatsapp ?: null,
        };
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $n = preg_replace('/\D/', '', (string) $this->whatsapp);

        if ($n === '') {
            return null;
        }

        return 'https://wa.me/' . (strlen($n) <= 11 ? '55' . $n : $n);
    }
}
