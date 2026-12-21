<?php

namespace Database\Seeders;

use App\Models\EventoCalendario;
use Illuminate\Database\Seeder;

// Eventos do layout de referência, OCULTOS (não aparecem no site).
// Ajuste datas, horários e locais no admin e ligue "Mostrar no site", ou apague.
class EventosCalendarioExemploSeeder extends Seeder
{
    public function run(): void
    {
        $eventos = [
            ['Encontro cultural',            'cultura',   '2026-11-29', null,    null],
            ['Jogo fora de casa',            'futebol',   '2026-11-29', null,    null],
            ['Confraternização de fim de ano','social',   '2026-12-06', '18:00', null],
            ['Assembleia geral',             'associacao','2026-12-12', '19:00', 'Sede da associação'],
            ['Campanha solidária',           'social',    '2026-12-20', '09:00', 'Sede da associação'],
        ];

        foreach ($eventos as [$titulo, $categoria, $data, $horario, $local]) {
            EventoCalendario::firstOrCreate(
                ['titulo' => $titulo, 'data_inicio' => $data],
                ['categoria' => $categoria, 'horario' => $horario, 'local' => $local, 'ativo' => false]
            );
        }
    }
}
