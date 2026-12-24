<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EventoCalendario;
use App\Support\CalendarioMes;
use DateTimeImmutable;
use Illuminate\Http\Request;

class CalendarioEventosController extends Controller
{
    public function index(Request $request)
    {
        $primeiro = CalendarioMes::primeiroDia((string) $request->query('mes', ''));
        $categoria = $request->query('categoria');
        if (! array_key_exists((string) $categoria, EventoCalendario::CATEGORIAS)) {
            $categoria = null;
        }

        [$inicio, $fim] = CalendarioMes::intervalo($primeiro);
        $ultimo = $primeiro->modify('last day of this month');

        $eventos = EventoCalendario::ativos()
            ->when($categoria, fn ($q) => $q->where('categoria', $categoria))
            ->noPeriodo($inicio->format('Y-m-d'), $fim->format('Y-m-d'))
            ->orderBy('data_inicio')->orderBy('horario')->orderBy('titulo')
            ->get();

        // Distribui cada evento em todos os dias que ele ocupa (limitado à grade)
        $porDia = [];
        foreach ($eventos as $evento) {
            $de = max($evento->data_inicio->format('Y-m-d'), $inicio->format('Y-m-d'));
            $ate = min(($evento->data_fim ?? $evento->data_inicio)->format('Y-m-d'), $fim->format('Y-m-d'));
            for ($d = new DateTimeImmutable($de); $d->format('Y-m-d') <= $ate; $d = $d->modify('+1 day')) {
                $porDia[$d->format('Y-m-d')][] = $evento;
            }
        }

        $semanas = CalendarioMes::semanas($primeiro, $porDia);

        // Lista "Eventos de <mês>": só os que acontecem dentro do mês exibido
        $doMes = $eventos->filter(fn ($e) =>
            $e->data_inicio->format('Y-m-d') <= $ultimo->format('Y-m-d')
            && ($e->data_fim ?? $e->data_inicio)->format('Y-m-d') >= $primeiro->format('Y-m-d')
        )->values();

        $titulo = CalendarioMes::MESES[(int) $primeiro->format('n')] . ' ' . $primeiro->format('Y');
        $nomeMes = mb_strtolower(CalendarioMes::MESES[(int) $primeiro->format('n')]);

        $anterior = $primeiro->modify('-1 month')->format('Y-m');
        $proximo = $primeiro->modify('+1 month')->format('Y-m');

        return view('web.eventos.calendario-eventos', compact(
            'semanas', 'doMes', 'titulo', 'nomeMes', 'categoria', 'anterior', 'proximo'
        ));
    }
}
