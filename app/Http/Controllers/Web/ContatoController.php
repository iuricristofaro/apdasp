<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContatoDados;
use App\Models\MensagemContato;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContatoController extends Controller
{
    public function index()
    {
        return view('web.contato.contato', [
            'dados'    => ContatoDados::atual(),
            'assuntos' => MensagemContato::ASSUNTOS,
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('contato')->with('success', 'Mensagem enviada!');
        }

        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'nome'      => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'  => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'assunto'   => ['required', Rule::in(MensagemContato::ASSUNTOS)],
            'mensagem'  => ['required', 'string', 'min:10', 'max:3000'],
            'consentimento' => ['accepted'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp para recebermos o retorno.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail para recebermos o retorno.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'mensagem.min'              => 'Escreva um pouco mais para entendermos o seu pedido.',
            'consentimento.accepted'    => 'Marque a caixa para autorizar o uso dos seus dados na resposta.',
        ]);

        unset($data['consentimento']);
        $data['consentimento_em'] = now();
        $data['status'] = 'nova';

        MensagemContato::create($data);

        return redirect()->route('contato')
            ->with('success', 'Mensagem enviada! Respondemos por e-mail ou WhatsApp assim que possível.');
    }
}
