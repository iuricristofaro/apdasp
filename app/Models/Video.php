<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'videos';

    protected $fillable = ['titulo', 'descricao', 'url', 'youtube_id', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenados(Builder $query): Builder
    {
        return $query->orderBy('ordem')->orderBy('id');
    }

    // Aceita watch?v=, youtu.be/, embed/, shorts/ e live/. Devolve null se não for YouTube.
    public static function extrairYoutubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $padrao = '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~';

        return preg_match($padrao, $url, $m) ? $m[1] : null;
    }

    public function getMiniaturaAttribute(): string
    {
        return 'https://img.youtube.com/vi/' . $this->youtube_id . '/hqdefault.jpg';
    }

    public function getEmbedUrlAttribute(): string
    {
        return 'https://www.youtube-nocookie.com/embed/' . $this->youtube_id . '?autoplay=1&rel=0';
    }
}