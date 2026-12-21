<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContatoDados extends Model
{
    protected $table = 'contato_dados';

    protected $fillable = ['endereco', 'whatsapp', 'email', 'atendimento', 'mapa_url'];

    // A linha única (criada vazia na primeira vez).
    public static function atual(): self
    {
        return static::query()->first() ?? static::create([]);
    }

    public function getWhatsappFormatadoAttribute(): ?string
    {
        return MensagemContato::formatarTelefone($this->whatsapp);
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        return MensagemContato::linkWhatsapp($this->whatsapp);
    }

    public function getEnderecoLinhasAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->endereco))));
    }
}
