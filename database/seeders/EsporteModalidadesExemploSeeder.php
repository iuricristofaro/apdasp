<?php

namespace Database\Seeders;

use App\Models\EsporteModalidade;
use Illuminate\Database\Seeder;

// Exemplos OCULTOS (ativo = false): edite os dados reais no admin e depois marque "Mostrar no site".
// Não rode este seeder no servidor de produção.
// Uso local:  php artisan db:seed --class=EsporteModalidadesExemploSeeder
class EsporteModalidadesExemploSeeder extends Seeder
{
    public function run(): void
    {
        $exemplos = [
            ['Futebol',    'Categorias, treinos e campeonatos.'],
            ['Futsal',     'Texto curto sobre a modalidade.'],
            ['Vôlei',      'Texto curto sobre a modalidade.'],
            ['Atletismo',  'Texto curto sobre a modalidade.'],
        ];

        foreach ($exemplos as $i => [$nome, $descricao]) {
            EsporteModalidade::updateOrCreate(
                ['nome' => $nome],
                ['descricao' => $descricao, 'ordem' => $i + 1, 'ativo' => false]
            );
        }
    }
}
