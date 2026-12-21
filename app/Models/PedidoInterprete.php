<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoInterprete extends Model
{
    protected $table = 'pedidos_interprete';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'data_evento', 'horario',
        'local_atividade', 'status', 'interprete', 'anotacoes',
    ];

    protected $casts = [
        'data_evento' => 'date',
    ];

    // Prazo mínimo (em dias) entre o pedido e o evento. No site aparece "a definir":
    // quando a diretoria decidir, troque aqui (ex.: 7) e o formulário passa a exigir.
    public const ANTECEDENCIA_MINIMA_DIAS = 0;

    public const STATUS = [
        'pendente'   => 'Pendente',
        'confirmado' => 'Confirmado',
        'realizado'  => 'Realizado',
        'cancelado'  => 'Cancelado',
    ];

    private const CORES = [
        'pendente'   => 'text-bg-warning',
        'confirmado' => 'text-bg-primary',
        'realizado'  => 'text-bg-success',
        'cancelado'  => 'text-bg-secondary',
    ];

    public function getStatusRotuloAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusCorAttribute(): string
    {
        return self::CORES[$this->status] ?? 'text-bg-secondary';
    }

    // "14:30" (o banco devolve "14:30:00")
    public function getHorarioFormatadoAttribute(): string
    {
        return substr((string) $this->horario, 0, 5);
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
