<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuemSomos;
use Illuminate\Http\Request;

class AdminQuemSomosController extends Controller
{
    public function index()
    {
        $paginas = QuemSomos::latest('updated_at')->paginate(15);

        return view('admin.quem-somos.index', compact('paginas'));
    }

    public function create()
    {
        return view('admin.quem-somos.create', ['pagina' => new QuemSomos(['ativo' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        $pagina = QuemSomos::create($data);
        $this->garantirUmAtivo($pagina);

        return redirect()->route('admin.quem-somos.index')
            ->with('success', 'Página cadastrada.');
    }

    public function edit(QuemSomos $quemSomos)
    {
        return view('admin.quem-somos.edit', ['pagina' => $quemSomos]);
    }

    public function update(Request $request, QuemSomos $quemSomos)
    {
        $quemSomos->update($this->validar($request));
        $this->garantirUmAtivo($quemSomos);

        return redirect()->route('admin.quem-somos.index')
            ->with('success', 'Página atualizada.');
    }

    public function destroy(QuemSomos $quemSomos)
    {
        $quemSomos->delete();

        return redirect()->route('admin.quem-somos.index')
            ->with('success', 'Página apagada.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'         => ['required', 'string', 'max:255'],
            'subtitulo'      => ['nullable', 'string', 'max:500'],
            'titulo_secao'   => ['required', 'string', 'max:255'],
            'texto_fundacao' => ['nullable', 'string'],
            'texto_atual'    => ['nullable', 'string'],
            'missao'         => ['nullable', 'string'],
            'visao'          => ['nullable', 'string'],
            'valores'        => ['nullable', 'string'],
            'cta_titulo'     => ['nullable', 'string', 'max:255'],
            'cta_botao'      => ['nullable', 'string', 'max:100'],
            'cta_url'        => ['nullable', 'string', 'max:255'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    // Só uma página pode ficar ativa por vez.
    private function garantirUmAtivo(QuemSomos $pagina): void
    {
        if ($pagina->ativo) {
            QuemSomos::where('id', '!=', $pagina->id)->update(['ativo' => false]);
        }
    }
}