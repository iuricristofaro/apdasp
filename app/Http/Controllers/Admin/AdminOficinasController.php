<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CursoOficina;
use App\Models\InscricaoCurso;
use Illuminate\Http\Request;

class AdminOficinasController extends Controller
{
    public function index()
    {
        $oficinas = CursoOficina::withCount('inscricoes')->ordenados()->get();

        return view('admin.servicos.oficinas.index', compact('oficinas'));
    }

    public function create()
    {
        $oficina = new CursoOficina(['ativo' => true, 'inscricoes_abertas' => true, 'ordem' => 0]);

        return view('admin.servicos.oficinas.create', compact('oficina'));
    }

    public function store(Request $request)
    {
        CursoOficina::create($this->validar($request));

        return redirect()->route('admin.servicos.oficinas.index')
            ->with('success', 'Curso cadastrado.');
    }

    public function edit(CursoOficina $oficina)
    {
        return view('admin.servicos.oficinas.edit', compact('oficina'));
    }

    public function update(Request $request, CursoOficina $oficina)
    {
        $oficina->update($this->validar($request));

        return redirect()->route('admin.servicos.oficinas.index')
            ->with('success', 'Curso atualizado.');
    }

    // Apaga o curso e, junto, a lista de inscritos dele.
    public function destroy(CursoOficina $oficina)
    {
        $oficina->delete();

        return redirect()->route('admin.servicos.oficinas.index')
            ->with('success', 'Curso apagado.');
    }

    public function inscritos(CursoOficina $oficina)
    {
        $oficina->loadCount('inscricoes');
        $inscritos = $oficina->inscricoes()->latest()->get();

        return view('admin.servicos.oficinas.inscritos', compact('oficina', 'inscritos'));
    }

    public function destroyInscricao(InscricaoCurso $inscricao)
    {
        $cursoId = $inscricao->curso_oficina_id;
        $inscricao->delete();

        return redirect()->route('admin.servicos.oficinas.inscritos', $cursoId)
            ->with('success', 'Inscrição removida.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'      => ['required', 'string', 'max:255'],
            'descricao'   => ['nullable', 'string', 'max:1000'],
            'dia_horario' => ['nullable', 'string', 'max:150'],
            'local'       => ['nullable', 'string', 'max:150'],
            'vagas'       => ['nullable', 'integer', 'min:0', 'max:9999'],
            'ordem'       => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['ordem']              = $data['ordem'] ?? 0;
        $data['inscricoes_abertas'] = $request->boolean('inscricoes_abertas');
        $data['ativo']              = $request->boolean('ativo');

        return $data;
    }
}
