<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FutebolMidia extends Model
{
    public const TIPOS = ['foto' => 'Foto', 'video' => 'Vídeo'];

    protected $table = 'futebol_midias';

    protected $fillable = [
        'tipo', 'titulo', 'descricao', 'imagem', 'miniatura', 'video_url', 'ordem', 'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    public function scopeTipo($q, string $tipo)
    {
        return $q->where('tipo', $tipo);
    }

    public function scopeOrdenados($q)
    {
        return $q->orderBy('ordem')->orderByDesc('id');
    }

    public function getImagemUrlAttribute(): ?string
    {
        return $this->imagem ? Storage::disk('public')->url($this->imagem) : null;
    }

    public function getMiniUrlAttribute(): ?string
    {
        $caminho = $this->miniatura ?: $this->imagem;

        return $caminho ? Storage::disk('public')->url($caminho) : null;
    }

    // ID do vídeo do YouTube (watch?v=, youtu.be/, embed/, shorts/), ou null
    public function getYoutubeIdAttribute(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $this->video_url, $m)) {
            return $m[1];
        }

        return null;
    }

    // Capa do vídeo: a enviada no admin; senão a do YouTube; senão null
    public function getCapaUrlAttribute(): ?string
    {
        if ($this->mini_url) {
            return $this->mini_url;
        }

        return $this->youtube_id ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg" : null;
    }
}