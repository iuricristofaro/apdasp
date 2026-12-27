<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventoCalendario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminCalendarioEventosController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'eventos', 'titulo' => 'Calendário de eventos']
        ];

        $categoria = $request->query('categoria');
        $periodo = $request->query('periodo', 'proximos');   // proximos | passados | todos

        $eventos = EventoCalendario::query()
            ->when(array_key_exists((string) $categoria, EventoCalendario::CATEGORIAS), fn ($q) => $q->where('categoria', $categoria))
            ->when($periodo === 'proximos', fn ($q) => $q->whereDate('data_inicio', '>=', today())->orderBy('data_inicio')->orderBy('horario'))
            ->when($periodo === 'passados', fn ($q) => $q->whereDate('data_inicio', '<', today())->orderByDesc('data_inicio'))
            ->when(! in_array($periodo, ['proximos', 'passados'], true), fn ($q) => $q->orderByDesc('data_inicio'))
            ->paginate(20)
            ->withQueryString();

        return view('admin.eventos.index', compact('eventos', 'categoria', 'periodo','caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'eventos', 'titulo' => 'Calendário de eventos'],
            ['url' => 'eventos', 'titulo' => 'Novo Calendário de eventos']
        ];

        $evento = new EventoCalendario(['ativo' => true, 'categoria' => 'social']);

        return view('admin.eventos.create', compact('evento','caminhos'));
    }

    public function store(Request $request)
    {
        EventoCalendario::create($this->validar($request));

        return redirect()->route('admin.calendario-eventos.index')->with('success', 'Evento cadastrado.');
    }

    public function edit(EventoCalendario $evento)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'eventos', 'titulo' => 'Calendário de eventos'],
            ['url' => 'eventos', 'titulo' => 'Editar Calendário de eventos']
        ];

        return view('admin.eventos.edit', compact('evento', 'caminhos'));
    }

    public function update(Request $request, EventoCalendario $evento)
    {
        $evento->update($this->validar($request));

        return redirect()->route('admin.calendario-eventos.index')->with('success', 'Evento atualizado.');
    }

    public function destroy(EventoCalendario $evento)
    {
        $evento->delete();

        return redirect()->route('admin.calendario-eventos.index')->with('success', 'Evento apagado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'      => ['required', 'string', 'max:120'],
            'categoria'   => ['required', Rule::in(array_keys(EventoCalendario::CATEGORIAS))],
            'data_inicio' => ['required', 'date'],
            'data_fim'    => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'horario'     => ['nullable', 'date_format:H:i'],
            'local'       => ['nullable', 'string', 'max:150'],
            'descricao'   => ['nullable', 'string', 'max:2000'],
        ], [
            'data_fim.after_or_equal' => 'A data final não pode ser antes da inicial.',
            'horario.date_format'     => 'Informe o horário no formato 18:00.',
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}
