<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Atleta;

class AdminAtletasController extends AdminEsporteController
{
    protected function model(): string
    {
        return Atleta::class;
    }

    protected function pasta(): string
    {
        return 'atletas';
    }

    protected function regras(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'modalidade' => 'nullable|string|max:100',
            'foto' => 'nullable|image|max:2048',
            'ordem' => 'nullable|integer|min:0',
        ];
    }

    protected function ordenar(Builder $q): Builder
    {
        return $q->orderBy('ordem')->orderBy('nome');
    }
}
