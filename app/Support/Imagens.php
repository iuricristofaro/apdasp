<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Salva uma foto enviada em duas versões (grande e miniatura) no disco "public".
 * Usa a extensão GD do PHP, que já vem no WAMP, no Laragon e no CloudPanel.
 * Se o GD não estiver disponível, guarda o arquivo original nas duas colunas.
 */
class Imagens
{
    public static function salvarComMiniatura(
        UploadedFile $arquivo,
        string $pasta,
        int $larguraMax = 1600,
        int $larguraMini = 600
    ): array {
        $ext = strtolower($arquivo->guessExtension() ?: $arquivo->getClientOriginalExtension());
        $ext = $ext === 'jpeg' ? 'jpg' : $ext;

        $grande = self::processar($arquivo->getRealPath(), $ext, $larguraMax);
        $mini   = self::processar($arquivo->getRealPath(), $ext, $larguraMini);

        if ($grande === null || $mini === null) {
            $caminho = $arquivo->store($pasta, 'public');

            return ['imagem' => $caminho, 'miniatura' => $caminho];
        }

        $nome = $pasta . '/' . Str::uuid();
        $disco = Storage::disk('public');

        $disco->put("{$nome}.{$ext}", $grande);
        $disco->put("{$nome}-mini.{$ext}", $mini);

        return ['imagem' => "{$nome}.{$ext}", 'miniatura' => "{$nome}-mini.{$ext}"];
    }

    public static function apagar(?string ...$caminhos): void
    {
        $caminhos = array_unique(array_filter($caminhos));

        if ($caminhos) {
            Storage::disk('public')->delete($caminhos);
        }
    }

    /**
     * Devolve o conteúdo binário da imagem redimensionada (largura máxima $larguraMax),
     * já corrigida a rotação do celular (EXIF), ou null se não for possível processar.
     */
    public static function processar(string $caminho, string $ext, int $larguraMax): ?string
    {
        if (! extension_loaded('gd') || ! in_array($ext, ['jpg', 'png', 'webp'], true)) {
            return null;
        }

        if ($ext === 'webp' && ! function_exists('imagewebp')) {
            return null;
        }

        @ini_set('memory_limit', '256M');

        $origem = @imagecreatefromstring((string) file_get_contents($caminho));

        if (! $origem) {
            return null;
        }

        // Fotos de celular vêm "deitadas" com uma marca de rotação no EXIF.
        if ($ext === 'jpg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($caminho);
            $giro = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;

            if ($giro !== 0) {
                $girada = imagerotate($origem, $giro, 0);
                if ($girada) {
                    $origem = $girada;
                }
            }
        }

        $largura = imagesx($origem);

        if ($largura > $larguraMax) {
            $reduzida = imagescale($origem, $larguraMax, -1, IMG_BICUBIC);
            if ($reduzida) {
                $origem = $reduzida;
            }
        }

        if ($ext !== 'jpg') {
            imagealphablending($origem, false);
            imagesavealpha($origem, true);
        }

        ob_start();
        match ($ext) {
            'jpg'   => imagejpeg($origem, null, 82),
            'png'   => imagepng($origem, null, 6),
            'webp'  => imagewebp($origem, null, 82),
        };

        return ob_get_clean() ?: null;
    }
}
