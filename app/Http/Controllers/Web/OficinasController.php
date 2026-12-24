<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CursoOficina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OficinasController extends Controller
{
    public function index()
    {
        $oficinas = CursoOficina::ativos()
            ->withCount('inscricoes')
            ->ordenados()
            ->get();

        return view('web.servicos.oficinas', compact('oficinas'));
    }

    public function inscrever(Request $request, CursoOficina $oficina)
    {
        // Campo-isca anti-robô: pessoas não veem, robôs preenchem.
        if ($request->filled('website')) {
            return redirect()->route('cursos-e-oficinas')->with('success', 'Inscrição enviada!');
        }

        abort_unless($oficina->ativo, 404);

        // Guarda só os dígitos do WhatsApp (vazio vira null).
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'nome'     => ['required', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp' => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'mensagem' => ['nullable', 'string', 'max:500'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp para recebermos o retorno.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail para recebermos o retorno.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
        ]);

        // Trava a linha do curso para duas pessoas não pegarem a última vaga ao mesmo tempo.
        return DB::transaction(function () use ($oficina, $data) {
            $curso = CursoOficina::whereKey($oficina->id)->lockForUpdate()->firstOrFail();
            $curso->loadCount('inscricoes');

            if (! $curso->aceita_inscricao) {
                return redirect()->route('cursos-e-oficinas')
                    ->with('error', 'As inscrições para "' . $curso->titulo . '" estão encerradas ou as vagas esgotaram.');
            }

            $jaInscrito = $curso->inscricoes()
                ->where(function ($q) use ($data) {
                    if (! empty($data['email'])) {
                        $q->orWhere('email', $data['email']);
                    }
                    if (! empty($data['whatsapp'])) {
                        $q->orWhere('whatsapp', $data['whatsapp']);
                    }
                })
                ->exists();

            if ($jaInscrito) {
                return redirect()->route('cursos-e-oficinas')
                    ->with('success', 'Você já está inscrito em "' . $curso->titulo . '". A equipe entra em contato.');
            }

            $curso->inscricoes()->create($data);

            return redirect()->route('cursos-e-oficinas')
                ->with('success', 'Inscrição enviada em "' . $curso->titulo . '"! A equipe confirma por e-mail ou WhatsApp.');
        });
    }
}
