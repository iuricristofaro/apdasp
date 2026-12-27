<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FutebolCampeonato as Campeonato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminTabelaController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'tabela', 'titulo' => 'Tabela de classificação']
        ];

        $campeonatos = Campeonato::withCount('times')->latest('id')->get();

        return view('admin.futebol.tabela.index', compact('campeonatos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'tabela', 'titulo' => 'Tabela de classificação'],
            ['url' => 'create', 'titulo' => 'Novo Tabela de classificação']
        ];

        $campeonato = new Campeonato(['ativo' => false, 'temporada' => (string) now()->year]);

        return view('admin.futebol.tabela.create', compact('campeonato', 'caminhos'));
    }

    public function store(Request $request)
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($request, $dados) {
            $campeonato = Campeonato::create($dados['campeonato']);
            $this->aplicarPublicacao($campeonato);
            $this->sincronizarTimes($campeonato, $dados['times'], $request->input('destaque'));
        });

        return redirect()->route('admin.futebol.tabela.index')
            ->with('success', 'Campeonato cadastrado.');
    }

    public function edit(Campeonato $campeonato)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'tabela', 'titulo' => 'Tabela de classificação'],
            ['url' => 'edit', 'titulo' => 'Editar Tabela de classificação']
        ];

        $campeonato->load('times');

        return view('admin.futebol.tabela.edit', compact('campeonato', 'caminhos'));
    }

    public function update(Request $request, Campeonato $campeonato)
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($request, $dados, $campeonato) {
            $campeonato->update($dados['campeonato']);
            $this->aplicarPublicacao($campeonato);
            $this->sincronizarTimes($campeonato, $dados['times'], $request->input('destaque'));
            $campeonato->touch(); // "Atualizada em" do site acompanha a última edição
        });

        return redirect()->route('admin.futebol.tabela.index')
            ->with('success', 'Tabela atualizada.');
    }

    public function destroy(Campeonato $campeonato)
    {
        $campeonato->delete(); // os times saem junto (cascade)

        return redirect()->route('admin.futebol.tabela.index')
            ->with('success', 'Campeonato apagado.');
    }

    // Só um campeonato fica visível no site: ao publicar este, os outros saem.
    private function aplicarPublicacao(Campeonato $campeonato): void
    {
        if ($campeonato->ativo) {
            Campeonato::where('id', '!=', $campeonato->id)->update(['ativo' => false]);
        }
    }

    /**
     * Linhas da grade: com "id" atualiza o time; sem "id" cria; time que sumiu da grade é apagado.
     */
    private function sincronizarTimes(Campeonato $campeonato, array $linhas, $destaque): void
    {
        $manter = [];

        foreach ($linhas as $i => $l) {
            $atributos = [
                'nome'          => trim($l['nome']),
                'vitorias'      => (int) ($l['vitorias'] ?? 0),
                'empates'       => (int) ($l['empates'] ?? 0),
                'derrotas'      => (int) ($l['derrotas'] ?? 0),
                'gols_pro'      => (int) ($l['gols_pro'] ?? 0),
                'gols_contra'   => (int) ($l['gols_contra'] ?? 0),
                'ajuste_pontos' => (int) ($l['ajuste_pontos'] ?? 0),
                'destaque'      => $destaque !== null && (string) $destaque === (string) $i,
            ];

            $time = ! empty($l['id']) ? $campeonato->times()->find($l['id']) : null;

            if ($time) {
                $time->update($atributos);
            } else {
                $time = $campeonato->times()->create($atributos);
            }

            $manter[] = $time->id;
        }

        $campeonato->times()->whereNotIn('id', $manter)->delete();
    }

    private function validar(Request $request): array
    {
        $v = $request->validate([
            'nome'                    => ['required', 'string', 'max:150'],
            'temporada'               => ['required', 'string', 'max:20'],
            'times'                   => ['nullable', 'array', 'max:40'],
            'times.*.id'              => ['nullable', 'integer'],
            'times.*.nome'            => ['required', 'string', 'max:100', 'distinct:ignore_case'],
            'times.*.vitorias'        => ['nullable', 'integer', 'min:0', 'max:999'],
            'times.*.empates'         => ['nullable', 'integer', 'min:0', 'max:999'],
            'times.*.derrotas'        => ['nullable', 'integer', 'min:0', 'max:999'],
            'times.*.gols_pro'        => ['nullable', 'integer', 'min:0', 'max:999'],
            'times.*.gols_contra'     => ['nullable', 'integer', 'min:0', 'max:999'],
            'times.*.ajuste_pontos'   => ['nullable', 'integer', 'min:-99', 'max:99'],
            'destaque'                => ['nullable'],
        ], [
            'times.*.nome.required'   => 'Informe o nome do time.',
            'times.*.nome.distinct'   => 'Há dois times com o mesmo nome.',
            'times.*.*.integer'       => 'Use só números inteiros.',
            'times.*.*.min'           => 'O valor não pode ser negativo.',
        ]);

        return [
            'campeonato' => [
                'nome'      => $v['nome'],
                'temporada' => $v['temporada'],
                'ativo'     => $request->boolean('ativo'),
            ],
            'times' => $v['times'] ?? [],
        ];
    }
}
