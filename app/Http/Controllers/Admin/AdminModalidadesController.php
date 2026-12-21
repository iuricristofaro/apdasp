<?php

namespace App\Http\Controllers\Admin;

use App\Models\Modalidade;

class AdminModalidadesController extends AdminEsporteController
{
    protected function model(): string
    {
        return Modalidade::class;
    }

    protected function pasta(): string
    {
        return 'modalidades';
    }

    protected function regras(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string|max:1000',
            'treinos' => 'nullable|string|max:150',
            'local' => 'nullable|string|max:150',
            'ordem' => 'nullable|integer|min:0',
        ];
    }
}
