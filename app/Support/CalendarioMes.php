<?php

namespace App\Support;

use DateTimeImmutable;

/**
 * Monta a grade de um mês (semanas de domingo a sábado) sem depender do Laravel.
 * Cada dia: ['data' => 'Y-m-d', 'dia' => int, 'no_mes' => bool, 'hoje' => bool, 'eventos' => array].
 */
class CalendarioMes
{
    public const MESES = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho',
        7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
    ];

    public const MESES_ABREV = [
        1 => 'JAN', 2 => 'FEV', 3 => 'MAR', 4 => 'ABR', 5 => 'MAI', 6 => 'JUN',
        7 => 'JUL', 8 => 'AGO', 9 => 'SET', 10 => 'OUT', 11 => 'NOV', 12 => 'DEZ',
    ];

    public static function primeiroDia(string $mes): DateTimeImmutable
    {
        if (! preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $mes, $m)) {
            return new DateTimeImmutable('first day of this month midnight');
        }

        return new DateTimeImmutable("{$m[1]}-{$m[2]}-01");
    }

    // Primeiro e último dia exibidos na grade (domingo da 1ª semana, sábado da última)
    public static function intervalo(DateTimeImmutable $primeiro): array
    {
        $inicio = $primeiro->modify('-' . (int) $primeiro->format('w') . ' days');
        $ultimo = $primeiro->modify('last day of this month');
        $fim = $ultimo->modify('+' . (6 - (int) $ultimo->format('w')) . ' days');

        return [$inicio, $fim];
    }

    /**
     * @param array<string, array> $eventosPorDia  'Y-m-d' => lista de eventos
     */
    public static function semanas(DateTimeImmutable $primeiro, array $eventosPorDia, ?string $hoje = null): array
    {
        $hoje ??= date('Y-m-d');
        [$inicio, $fim] = self::intervalo($primeiro);
        $mesAtual = $primeiro->format('Y-m');

        $semanas = [];
        $semana = [];

        for ($d = $inicio; $d <= $fim; $d = $d->modify('+1 day')) {
            $data = $d->format('Y-m-d');
            $semana[] = [
                'data'    => $data,
                'dia'     => (int) $d->format('j'),
                'no_mes'  => $d->format('Y-m') === $mesAtual,
                'hoje'    => $data === $hoje,
                'eventos' => $eventosPorDia[$data] ?? [],
            ];

            if (count($semana) === 7) {
                $semanas[] = $semana;
                $semana = [];
            }
        }

        return $semanas;
    }
}
