<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FutebolJogo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminJogosController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'jogos', 'titulo' => 'Jogos e resultados'],
        ];

        $jogos = FutebolJogo::query()
            ->when($request->filled('situacao'), fn ($q) => $q->where('situacao', $request->situacao))
            ->when($request->filled('busca'), function ($q) use ($request) {
                $termo = '%' . $request->busca . '%';
                $q->where(fn ($w) => $w->where('adversario', 'like', $termo)
                    ->orWhere('competicao', 'like', $termo)
                    ->orWhere('local', 'like', $termo));
            })
            ->orderByDesc('data_jogo')
            ->orderByDesc('horario')
            ->paginate(20)
            ->withQueryString();

        return view('admin.futebol.jogos.index', compact('jogos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'jogos', 'titulo' => 'Jogos e resultados'],
            ['url' => 'create', 'titulo' => 'Novo Jogos e resultados'],
        ];

        $jogo = new FutebolJogo(['mando' => 'casa', 'situacao' => 'agendado', 'competicao' => 'Campeonato']);

        return view('admin.futebol.jogos.create', compact('jogo', 'caminhos'));
    }

    public function store(Request $request)
    {
        FutebolJogo::create($this->validar($request));

        return redirect()->route('admin.futebol.jogos.index')
            ->with('success', 'Jogo cadastrado.');
    }

    public function edit(FutebolJogo $jogo)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'jogos', 'titulo' => 'Jogos e resultados'],
            ['url' => 'edit', 'titulo' => 'Editar Jogos e resultados'],
        ];
        
        return view('admin.futebol.jogos.edit', compact('jogo', 'caminhos'));
    }

    public function update(Request $request, FutebolJogo $jogo)
    {
        $jogo->update($this->validar($request));

        return redirect()->route('admin.futebol.jogos.index')
            ->with('success', 'Jogo atualizado.');
    }

    public function destroy(FutebolJogo $jogo)
    {
        $jogo->delete();

        return redirect()->route('admin.futebol.jogos.index')
            ->with('success', 'Jogo apagado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'data_jogo'       => ['required', 'date'],
            'horario'         => ['nullable', 'date_format:H:i'],
            'competicao'      => ['required', 'string', 'max:60'],
            'adversario'      => ['required', 'string', 'max:100'],
            'mando'           => ['required', Rule::in(array_keys(FutebolJogo::MANDOS))],
            'local'           => ['nullable', 'string', 'max:150'],
            'situacao'        => ['required', Rule::in(array_keys(FutebolJogo::SITUACOES))],
            'gols_apdasp'     => ['nullable', 'integer', 'min:0', 'max:99', 'required_if:situacao,realizado'],
            'gols_adversario' => ['nullable', 'integer', 'min:0', 'max:99', 'required_if:situacao,realizado'],
        ], [
            'horario.date_format'           => 'Informe o horário no formato 14:30.',
            'gols_apdasp.required_if'       => 'Informe os gols da APDASP para um jogo realizado.',
            'gols_adversario.required_if'   => 'Informe os gols do adversário para um jogo realizado.',
        ]);

        // Só jogo realizado tem placar: ao mudar para adiado/cancelado, o placar antigo some.
        if ($data['situacao'] !== 'realizado') {
            $data['gols_apdasp'] = null;
            $data['gols_adversario'] = null;
        }

        return $data;
    }
}
