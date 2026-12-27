<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuemSomos;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminQuemSomosController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'quemsomos', 'titulo' => 'Quem Somos'],
        ];
        $paginas = QuemSomos::latest('updated_at')->paginate(15);

        return view('admin.quemsomos.index', compact('paginas', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'quemsomos', 'titulo' => 'Quem Somos'],
            ['url' => 'create', 'titulo' => 'Nova página'],
        ];

        return view('admin.quemsomos.create', compact('caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        $pagina = QuemSomos::create($data);
        $this->garantirUmAtivo($pagina);

        Toast::success('Página cadastrada com sucesso!');
        return redirect()->route('admin.quemsomos.index');
    }

    public function edit(QuemSomos $quemsomos)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => route('admin.quemsomos.index'), 'titulo' => 'Quem Somos'],
            ['url' => 'edit', 'titulo' => 'Editar página'],
        ];

        return view('admin.quemsomos.edit', compact('pagina', 'caminhos'));
    }

    public function update(Request $request, QuemSomos $quemsomos)
    {
        $quemsomos->update($this->validar($request));
        $this->garantirUmAtivo($quemsomos);

        Toast::success('Página atualizada com sucesso!');
        return redirect()->route('admin.quemsomos.index');
    }

    public function destroy(QuemSomos $quemsomos)
    {
        $quemsomos->delete();

        return redirect()->route('admin.quemsomos.index')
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