<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AdminHome extends Model
{
    protected $table = 'admin_home';

    protected $fillable = [
    'secao', 'titulo', 'descricao', 'link', 'imagem',
    'data', 'hora', 'local', 'categoria', 'botao', 'botao2', 'link2', 'tema', 'forma', 'ordem', 'ativo',
    'mandante', 'placar', 'visitante', 'resultado',
];

    protected $casts = ['data' => 'date', 'ativo' => 'boolean', 'forma' => 'boolean'];

    /** Seções do módulo Esporte (páginas públicas /esporte/...). */
    public const MODALIDADES = 'modalidades';
    public const ATLETAS     = 'atletas';
    public const CAMPEONATOS = 'campeonatos';
    public const RESULTADOS  = 'resultados';

    /** Seções da Home e os campos que cada uma usa no formulário. */
    public const SECOES = [
        'slider'     => ['label' => 'Slider',               'campos' => ['titulo', 'descricao', 'botao', 'link', 'botao2', 'link2', 'tema', 'forma', 'imagem', 'ordem', 'ativo']],
        'noticias'   => ['label' => 'Últimas notícias',     'campos' => ['titulo', 'descricao', 'link', 'imagem', 'data', 'ativo']],
        'calendario' => ['label' => 'Calendário de eventos', 'campos' => ['titulo', 'descricao', 'data', 'hora', 'local', 'categoria', 'ativo']],
        'servicos'   => ['label' => 'Serviços',             'campos' => ['titulo', 'descricao', 'link', 'ordem', 'ativo']],
        'parceiros'  => ['label' => 'Parceiros',            'campos' => ['titulo', 'link', 'imagem', 'ordem', 'ativo']],
    ];

    public const TEMAS = ['escuro' => 'Azul escuro', 'amarelo' => 'Amarelo', 'azul' => 'Azul'];

    public const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    public const CATEGORIAS = [
        'futebol' => 'Futebol', 'social' => 'Social',
        'cultura' => 'Cultura e lazer', 'associacao' => 'Associação',
    ];

    public function scopeSecao(Builder $q, string $secao): Builder
    {
        return $q->where('secao', $secao);
    }

    public function scopeAtivos(Builder $q): Builder
    {
        return $q->where('ativo', true);
    }

    /** Título com *palavras* em destaque (amarelo/azul): escapa o HTML e troca *x* por <em>x</em>. */
    public function getTituloHtmlAttribute(): string
    {
        return preg_replace('/\*(.+?)\*/u', '<em>$1</em>', e($this->titulo));
    }

    public function getDiaAttribute(): ?string
    {
        return $this->data?->format('d');
    }

    public function getMesAbrevAttribute(): ?string
    {
        return $this->data ? mb_strtoupper(mb_substr(self::MESES[$this->data->month - 1], 0, 3)) : null;
    }

    public function getDataExtensoAttribute(): ?string
    {
        return $this->data ? $this->data->day . ' de ' . self::MESES[$this->data->month - 1] . ' de ' . $this->data->year : null;
    }

    public function getImagemUrlAttribute(): ?string
    {
        return $this->imagem ? Storage::disk('public')->url($this->imagem) : null;
    }

    /** Tudo o que a Home pública precisa, já filtrado e ordenado. */
    public static function paraHome(): array
    {
        $g = static::ativos()->get()->groupBy('secao');
        $pega = fn (string $s) => $g->get($s, collect());

        return [
            'slider'     => $pega('slider')->sortBy('ordem')->values(),
            'noticias'   => $pega('noticias')->sortByDesc('data')->take(4)->values(),
            'calendario' => $pega('calendario')->filter(fn ($e) => $e->data && $e->data->gte(today()))->sortBy('data')->take(6)->values(),
            'servicos'   => $pega('servicos')->sortBy('ordem')->values(),
            'parceiros'  => $pega('parceiros')->sortBy('ordem')->values(),
        ];
    }
}
