<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PedidoAssociacao;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssocieSeController extends Controller
{
    public function index()
    {
        return view('web.associese.associe-se', [
            'interesses' => PedidoAssociacao::INTERESSES,
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca: pessoas não veem, robôs preenchem. Finge sucesso e não grava.
        if ($request->filled('website')) {
            return redirect()->route('associe-se')
                ->with('success', 'Pedido enviado!');
        }

        // Guarda só os dígitos do WhatsApp.
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp),
        ]);

        $data = $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'max:255'],
            'whatsapp'        => ['required', 'digits_between:10,13'],
            'data_nascimento' => ['required', 'date', 'after:1900-01-01', 'before:today'],
            'cidade'          => ['required', 'string', 'max:120'],
            'interesse'       => ['required', Rule::in(PedidoAssociacao::INTERESSES)],
            'aceita_estatuto' => ['accepted'],
        ], [
            'whatsapp.digits_between'  => 'Informe o WhatsApp com DDD.',
            'data_nascimento.before'   => 'A data de nascimento precisa ser anterior a hoje.',
            'aceita_estatuto.accepted' => 'É preciso aceitar o estatuto para enviar o pedido.',
        ]);

        $data['aceita_estatuto'] = true;
        $data['status']          = 'pendente';

        PedidoAssociacao::create($data);

        return redirect()->route('associe-se')
            ->with('success', 'Pedido enviado! Entraremos em contato em breve.');
    }
}