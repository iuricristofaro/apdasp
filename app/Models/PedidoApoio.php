<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoApoio extends Model
{
    protected $table = 'pedidos_apoio';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'assunto', 'mensagem', 'status', 'anotacoes',
    ];

    // Opções do campo "Assunto" do formulário.
    public const ASSUNTOS = ['Direitos', 'Saúde e benefícios', 'Trabalho e estudo', 'Outros'];

    public const STATUS = [
        'pendente'    => 'Pendente',
        'atendimento' => 'Em atendimento',
        'concluido'   => 'Concluído',
    ];

    private const CORES = [
        'pendente'    => 'text-bg-warning',
        'atendimento' => 'text-bg-primary',
        'concluido'   => 'text-bg-success',
    ];

    public function getStatusRotuloAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusCorAttribute(): string
    {
        return self::CORES[$this->status] ?? 'text-bg-secondary';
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
