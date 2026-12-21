<?php

namespace Database\Seeders;

use App\Models\AdminHome;
use Illuminate\Database\Seeder;

/** Dados de exemplo do Esporte. Rode: php artisan db:seed --class=EsporteSeeder */
class EsporteSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Futebol', 'Categorias, treinos e campeonatos.'], ['Futsal', 'Texto curto sobre a modalidade.'], ['Vôlei', 'Texto curto sobre a modalidade.'],
                  ['Atletismo', 'Texto curto sobre a modalidade.'], ['Natação', 'Texto curto sobre a modalidade.'], ['Tênis de mesa', 'Texto curto sobre a modalidade.']] as $i => [$t, $d]) {
            AdminHome::create(['secao' => 'modalidades', 'titulo' => $t, 'descricao' => $d, 'hora' => 'Dia e horário', 'local' => 'Local do treino', 'ordem' => $i + 1]);
        }
        foreach ([['Nome do atleta', 'Futebol'], ['Nome da atleta', 'Vôlei'], ['Nome do atleta', 'Atletismo'], ['Nome da atleta', 'Natação']] as $i => [$n, $m]) {
            AdminHome::create(['secao' => 'atletas', 'titulo' => $n, 'descricao' => $m, 'ordem' => $i + 1]);
        }
        foreach ([[10, 'Campeonato Paulista de Futebol', 'Futebol', '14h', 'Campo da APDASP'], [24, 'Torneio de Futsal', 'Futsal', '10h', 'Ginásio'], [60, 'Copa de Vôlei', 'Vôlei', '9h', 'A definir']] as [$dias, $t, $m, $h, $l]) {
            AdminHome::create(['secao' => 'campeonatos', 'titulo' => $t, 'descricao' => $m, 'data' => today()->addDays($dias), 'hora' => $h, 'local' => $l]);
        }
        foreach ([[-7, 'Campeonato Paulista', 'APDASP', '2 x 1', 'Time adversário', 'V'], [-14, 'Campeonato Paulista', 'Time adversário', '1 x 1', 'APDASP', 'E'], [-21, 'Torneio de Futsal', 'APDASP', '0 x 3', 'Time adversário', 'D']] as [$dias, $t, $a, $p, $b, $r]) {
            AdminHome::create(['secao' => 'resultados', 'titulo' => $t, 'data' => today()->addDays($dias), 'mandante' => $a, 'placar' => $p, 'visitante' => $b, 'resultado' => $r]);
        }
    }
}
