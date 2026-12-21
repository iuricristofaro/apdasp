<?php

namespace Database\Seeders;

use App\Models\CursoOficina;
use Illuminate\Database\Seeder;

// Cria os 4 cursos de exemplo do layout, INATIVOS (não aparecem no site).
// Abra cada um no admin, preencha dia/horário, local e vagas e marque "Ativo".
class CursoOficinaSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = ['Libras para iniciantes', 'Oficina de artes', 'Informática básica', 'Preparação para o mercado de trabalho'];

        foreach ($cursos as $i => $titulo) {
            CursoOficina::firstOrCreate(
                ['titulo' => $titulo],
                ['ordem' => $i + 1, 'ativo' => false, 'inscricoes_abertas' => true]
            );
        }
    }
}
