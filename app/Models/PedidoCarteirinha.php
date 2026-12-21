<?php

namespace App\Models;

use App\Support\Imagens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PedidoCarteirinha extends Model
{
    protected $table = 'pedidos_carteirinha';

    protected $fillable = [
        'nome', 'email', 'whatsapp', 'matricula', 'tipo', 'foto',
        'status', 'validade', 'anotacoes',
    ];

    protected $casts = [
        'validade' => 'date',
    ];

    public const TIPOS = ['Primeira via', 'Renovação'];

    public const STATUS = [
        'pendente'    => 'Pendente',
        'em_producao' => 'Em produção',
        'pronta'      => 'Pronta',
        'entregue'    => 'Entregue',
        'recusado'    => 'Recusado',
    ];

    private const CORES = [
        'pendente'    => 'text-bg-warning',
        'em_producao' => 'text-bg-primary',
        'pronta'      => 'text-bg-info',
        'entregue'    => 'text-bg-success',
        'recusado'    => 'text-bg-danger',
    ];

    // Disco PRIVADO (fora de public/): a foto do associado só é vista pelo admin, logado.
    public const DISCO = 'local';

    public function getStatusRotuloAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusCorAttribute(): string
    {
        return self::CORES[$this->status] ?? 'text-bg-secondary';
    }

    // 03/2027 (formato da carteirinha)
    public function getValidadeFormatadaAttribute(): ?string
    {
        return $this->validade?->format('m/Y');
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

    /**
     * Salva a foto (largura máx. 900 px, rotação do celular corrigida) no disco privado
     * e devolve o caminho. Sem GD, guarda o arquivo original.
     */
    public static function guardarFoto(UploadedFile $arquivo): string
    {
        $ext = strtolower($arquivo->guessExtension() ?: $arquivo->getClientOriginalExtension());
        $ext = $ext === 'jpeg' ? 'jpg' : $ext;

        $binario = Imagens::processar($arquivo->getRealPath(), $ext, 900);

        if ($binario === null) {
            return $arquivo->store('carteirinhas', self::DISCO);
        }

        $caminho = 'carteirinhas/' . Str::uuid() . '.' . $ext;
        Storage::disk(self::DISCO)->put($caminho, $binario);

        return $caminho;
    }

    public static function apagarFoto(?string $caminho): void
    {
        if ($caminho) {
            Storage::disk(self::DISCO)->delete($caminho);
        }
    }
}
