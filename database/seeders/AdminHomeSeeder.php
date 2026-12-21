<?php

namespace Database\Seeders;

use App\Models\AdminHome;
use Illuminate\Database\Seeder;

/** Dados de exemplo: deixam a Home igual ao modelo. Rode: php artisan db:seed --class=AdminHomeSeeder */
class AdminHomeSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['Esporte, cultura e lazer *sem barreiras* de comunicação.', 'Há mais de 30 anos a APDASP reúne a comunidade surda de São Paulo em campeonatos, eventos e ações sociais.', 'Associe-se', '/associe-se', 'Ver calendário', '/calendario', 'escuro', true],
            ['Futebol: acompanhe *jogos, placares* e a tabela.', 'Veja as próximas partidas, os resultados e a classificação da equipe.', 'Jogos e resultados', '/futebol/jogos', 'Tabela de classificação', '/futebol/tabela', 'amarelo', false],
            ['Seja *voluntário* e fortaleça a comunidade.', 'Doe seu tempo e talento em eventos, ações sociais, Libras e comunicação.', 'Quero ajudar', '/social/voluntario', 'Ações sociais', '/social/acoes', 'azul', true],
            ['Conteúdo em *Libras*, com legenda em português.', 'Assista aos vídeos da associação e peça um intérprete para o seu evento.', 'Ver vídeos', '/multimidia/videos', 'Pedir intérprete', '/servicos/interprete', 'escuro', false],
        ];
        foreach ($slides as $i => [$t, $d, $b1, $l1, $b2, $l2, $tema, $forma]) {
            AdminHome::create(['secao' => 'slider', 'titulo' => $t, 'descricao' => $d, 'botao' => $b1, 'link' => $l1,
                'botao2' => $b2, 'link2' => $l2, 'tema' => $tema, 'forma' => $forma, 'ordem' => $i + 1]);
        }

        foreach ([
            ['Título da notícia em destaque', 'Resumo curto da matéria principal em até duas linhas, com linguagem simples e direta.', '2026-11-12'],
            ['Título de outra notícia da associação', null, '2026-11-10'],
            ['Título de notícia sobre o campeonato de futebol', null, '2026-11-05'],
            ['Título de notícia sobre ações sociais', null, '2026-10-28'],
        ] as [$t, $d, $data]) {
            AdminHome::create(['secao' => 'noticias', 'titulo' => $t, 'descricao' => $d, 'data' => $data]);
        }

        // Datas relativas a hoje, para o calendário sempre ter eventos futuros
        foreach ([
            [3, 'Jogo do campeonato de futebol', '14h', 'Campo da APDASP, São Paulo', 'futebol'],
            [10, 'Encontro cultural', '10h', 'Sede da associação', 'social'],
            [17, 'Confraternização de fim de ano', '18h', 'Local a definir', 'associacao'],
        ] as [$dias, $t, $h, $l, $c]) {
            AdminHome::create(['secao' => 'calendario', 'titulo' => $t, 'hora' => $h, 'local' => $l, 'categoria' => $c, 'data' => today()->addDays($dias)]);
        }

        foreach ([
            ['Intérprete de Libras', 'Solicite acompanhamento em eventos e atendimentos.'],
            ['Cursos e oficinas', 'Libras, esportes, artes e formação profissional.'],
            ['Orientação e apoio', 'Informação sobre direitos e acesso a serviços.'],
            ['Carteirinha de associado', 'Peça ou renove a sua carteirinha.'],
        ] as $i => [$t, $d]) {
            AdminHome::create(['secao' => 'servicos', 'titulo' => $t, 'descricao' => $d, 'ordem' => $i + 1]);
        }

        foreach (range(1, 8) as $i) {
            AdminHome::create(['secao' => 'parceiros', 'titulo' => "Parceiro $i", 'ordem' => $i]);
        }
    }
}
