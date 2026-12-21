<?php

namespace Database\Seeders;

use App\Models\Campeonato;
use Illuminate\Database\Seeder;

// Cria o campeonato de exemplo do layout, NÃO publicado (não aparece no site).
// Abra no admin, troque nome, temporada e times pelos reais e marque "Mostrar no site".
class CampeonatoExemploSeeder extends Seeder
{
    public function run(): void
    {
        if (Campeonato::where('nome', 'Campeonato de exemplo')->exists()) {
            return;
        }

        $camp = Campeonato::create(['nome' => 'Campeonato de exemplo', 'temporada' => '2026', 'ativo' => false]);

        // nome, V, E, D, GP, GC, destaque
        $times = [
            ['Time A', 6, 2, 0, 18, 5, false],
            ['APDASP', 5, 2, 1, 14, 7, true],
            ['Time B', 4, 1, 3, 11, 10, false],
            ['Time C', 2, 3, 3, 8, 10, false],
            ['Time D', 1, 2, 5, 6, 15, false],
            ['Time E', 0, 2, 6, 4, 14, false],
        ];

        foreach ($times as [$nome, $v, $e, $d, $gp, $gc, $destaque]) {
            $camp->times()->create([
                'nome' => $nome, 'vitorias' => $v, 'empates' => $e, 'derrotas' => $d,
                'gols_pro' => $gp, 'gols_contra' => $gc, 'destaque' => $destaque,
            ]);
        }
    }
}
