<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensagemContato extends Model
{
    protected $table = 'mensagens_contato';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'assunto', 'mensagem', 'consentimento_em', 'status', 'anotacoes',
    ];

    protected $casts = [
        'consentimento_em' => 'datetime',
    ];

    // Opções do campo "Assunto" (o layout mostra "Associação"; as demais são sugestões: ajuste).
    public const ASSUNTOS = ['Associação', 'Futebol', 'Cultura e lazer', 'Imprensa', 'Parcerias', 'Outros'];

    public const STATUS = [
        'nova'       => 'Nova',
        'respondida' => 'Respondida',
        'arquivada'  => 'Arquivada',
    ];

    private const CORES = [
        'nova'       => 'text-bg-warning',
        'respondida' => 'text-bg-success',
        'arquivada'  => 'text-bg-secondary',
    ];

    public function getStatusRotuloAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusCorAttribute(): string
    {
        return self::CORES[$this->status] ?? 'text-bg-secondary';
    }

    public function getWhatsappFormatadoAttribute(): ?string
    {
        return self::formatarTelefone($this->whatsapp);
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        return self::linkWhatsapp($this->whatsapp);
    }

    public static function formatarTelefone(?string $valor): ?string
    {
        $n = preg_replace('/\D/', '', (string) $valor);

        return match (strlen($n)) {
            11      => sprintf('(%s) %s-%s', substr($n, 0, 2), substr($n, 2, 5), substr($n, 7)),
            10      => sprintf('(%s) %s-%s', substr($n, 0, 2), substr($n, 2, 4), substr($n, 6)),
            default => $valor ?: null,
        };
    }

    public static function linkWhatsapp(?string $valor): ?string
    {
        $n = preg_replace('/\D/', '', (string) $valor);

        return $n === '' ? null : 'https://wa.me/' . (strlen($n) <= 11 ? '55' . $n : $n);
    }
}
