<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImprensaConfig extends Model
{
    protected $table = 'imprensa_config';

    protected $fillable = ['responsavel', 'email', 'whatsapp', 'logotipo', 'apresentacao'];

    // Registro único: devolve o existente ou um vazio (ainda não salvo).
    public static function atual(): self
    {
        return static::first() ?? new static();
    }

    public function getLogotipoUrlAttribute(): ?string
    {
        return $this->logotipo ? asset('storage/' . $this->logotipo) : null;
    }

    public function getApresentacaoUrlAttribute(): ?string
    {
        return $this->apresentacao ? asset('storage/' . $this->apresentacao) : null;
    }

    // (11) 90000-0000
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
