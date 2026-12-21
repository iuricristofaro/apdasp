<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Resultado;

class AdminResultadosController extends AdminEsporteController
{
    protected function model(): string
    {
        return Resultado::class;
    }

    protected function pasta(): string
    {
        return 'resultados';
    }

    protected function regras(): array
    {
        return [
            'competicao' => 'required|string|max:150',
            'data' => 'required|date',
            'mandante' => 'nullable|string|max:100',
            'placar' => 'nullable|string|max:10',
            'visitante' => 'nullable|string|max:100',
            'resultado' => 'nullable|in:V,E,D',
        ];
    }

    protected function ordenar(Builder $q): Builder
    {
        return $q->orderByDesc('data')->orderByDesc('id');
    }
}
