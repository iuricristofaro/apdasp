<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PedidoInterprete;
use Illuminate\Http\Request;

class InterpreteController extends Controller
{
    public function index()
    {
        return view('web.servicos.interprete', [
            'dataMinima' => now()->addDays(PedidoInterprete::ANTECEDENCIA_MINIMA_DIAS)->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('interprete-de-libras')->with('success', 'Pedido enviado!');
        }

        // Guarda só os dígitos do WhatsApp (vazio vira null).
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $dataMinima = now()->addDays(PedidoInterprete::ANTECEDENCIA_MINIMA_DIAS)->toDateString();

        $data = $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'email'           => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'        => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'data_evento'     => ['required', 'date', 'after_or_equal:' . $dataMinima],
            'horario'         => ['required', 'date_format:H:i'],
            'local_atividade' => ['required', 'string', 'max:1500'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp para recebermos o retorno.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail para recebermos o retorno.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'data_evento.after_or_equal' => 'Escolha uma data a partir de ' . now()->addDays(PedidoInterprete::ANTECEDENCIA_MINIMA_DIAS)->format('d/m/Y') . '.',
            'horario.date_format'       => 'Informe o horário no formato 14:30.',
        ]);

        $data['status'] = 'pendente';

        PedidoInterprete::create($data);

        return redirect()->route('interprete-de-libras')
            ->with('success', 'Pedido enviado! A equipe confirma por e-mail ou WhatsApp em mensagem.');
    }
}
