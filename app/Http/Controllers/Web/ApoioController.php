<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PedidoApoio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApoioController extends Controller
{
    public function index()
    {
        return view('web.servicos.apoio', [
            'assuntos' => PedidoApoio::ASSUNTOS,
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('orientacao-e-apoio')->with('success', 'Pedido enviado!');
        }

        // Guarda só os dígitos do WhatsApp (vazio vira null).
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'nome'     => ['required', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp' => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'assunto'  => ['required', Rule::in(PedidoApoio::ASSUNTOS)],
            'mensagem' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp para recebermos o retorno.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail para recebermos o retorno.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'mensagem.min'              => 'Conte um pouco mais sobre o que você precisa.',
        ]);

        $data['status'] = 'pendente';

        PedidoApoio::create($data);

        return redirect()->route('orientacao-e-apoio')
            ->with('success', 'Pedido enviado! A equipe responde por e-mail ou WhatsApp em mensagem.');
    }
}
