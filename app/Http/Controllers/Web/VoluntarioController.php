<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Voluntario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoluntarioController extends Controller
{
    public function index()
    {
        return view('web.voluntario.voluntario', [
            'areas' => Voluntario::AREAS,
        ]);
    }

    public function store(Request $request)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('seja-voluntario')
                ->with('success', 'Cadastro enviado!');
        }

        // Guarda só os dígitos do WhatsApp.
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp),
        ]);

        $data = $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'max:255'],
            'whatsapp'        => ['required', 'digits_between:10,13'],
            'area_interesse'  => ['required', Rule::in(Voluntario::AREAS)],
            'disponibilidade' => ['nullable', 'string', 'max:1000'],
        ], [
            'whatsapp.digits_between' => 'Informe o WhatsApp com DDD.',
        ]);

        $data['status'] = 'pendente';

        Voluntario::create($data);

        return redirect()->route('seja-voluntario')
            ->with('success', 'Cadastro enviado! Obrigado por querer ajudar, entraremos em contato.');
    }
}