<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Campeonato;

class AdminCampeonatosController extends AdminEsporteController
{
    protected function model(): string
    {
        return Campeonato::class;
    }

    protected function pasta(): string
    {
        return 'campeonatos';
    }

    protected function regras(): array
    {
        return [
            'nome' => 'required|string|max:150',
            'modalidade' => 'nullable|string|max:100',
            'data' => 'required|date',
            'hora' => 'nullable|string|max:20',
            'local' => 'nullable|string|max:150',
        ];
    }

    protected function ordenar(Builder $q): Builder
    {
        return $q->orderByDesc('data')->orderByDesc('id');
    }
}
