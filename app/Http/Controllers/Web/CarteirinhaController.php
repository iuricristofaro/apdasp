<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PedidoCarteirinha;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarteirinhaController extends Controller
{
    public function index()
    {
        return view('web.servicos.carteirinha', [
            'tipos' => PedidoCarteirinha::TIPOS,
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('carteirinha-de-associado')->with('success', 'Pedido enviado!');
        }

        // Guarda só os dígitos do WhatsApp (vazio vira null).
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'nome'      => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'  => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'matricula' => ['nullable', 'string', 'max:30'],
            'tipo'      => ['required', Rule::in(PedidoCarteirinha::TIPOS)],
            'foto'      => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp para recebermos o retorno.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail para recebermos o retorno.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'foto.required'             => 'Envie uma foto 3x4.',
            'foto.image'                => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.mimes'                => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.max'                  => 'A foto pode ter no máximo 5 MB.',
            'foto.uploaded'             => 'Não foi possível enviar a foto. Tente uma imagem menor (até 5 MB).',
        ]);

        $data['foto']   = PedidoCarteirinha::guardarFoto($request->file('foto'));
        $data['status'] = 'pendente';

        PedidoCarteirinha::create($data);

        return redirect()->route('carteirinha-de-associado')
            ->with('success', 'Pedido enviado! A equipe confere sua situação e responde por e-mail ou WhatsApp em mensagem.');
    }
}
