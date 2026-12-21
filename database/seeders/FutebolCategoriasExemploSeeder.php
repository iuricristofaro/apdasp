<?php

namespace Database\Seeders;

use App\Models\FutebolCategoria;
use Illuminate\Database\Seeder;

// Cria as 6 categorias de exemplo do layout, OCULTAS (não aparecem no site).
// Abra cada uma no admin, confira o texto, preencha dia, horário e local dos treinos
// e marque "Mostrar no site". Apague as que a APDASP não tem.
class FutebolCategoriasExemploSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['Principal / Adulto', 'Equipe principal, a partir de 18 anos.'],
            ['Master / Veteranos', 'Para atletas acima de uma idade mínima.'],
            ['Sub-20', 'Categoria de base.'],
            ['Sub-17', 'Categoria de base.'],
            ['Feminino', 'Equipe feminina de futebol.'],
            ['Society', 'Jogos e torneios de futebol society.'],
        ];

        foreach ($categorias as $i => [$nome, $descricao]) {
            FutebolCategoria::firstOrCreate(
                ['nome' => $nome],
                ['descricao' => $descricao, 'ordem' => $i + 1, 'ativo' => false]
            );
        }
    }
}
