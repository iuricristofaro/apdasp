<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContatoDados;
use App\Models\MensagemContato;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminContatoController extends Controller
{
    // ---------- Mensagens recebidas ----------

    public function index(Request $request)
    {
        $status = $request->query('status');
        $assunto = $request->query('assunto');
        $busca = trim((string) $request->query('busca'));

        $mensagens = MensagemContato::query()
            ->when(array_key_exists((string) $status, MensagemContato::STATUS), fn ($q) => $q->where('status', $status))
            ->when(in_array($assunto, MensagemContato::ASSUNTOS, true), fn ($q) => $q->where('assunto', $assunto))
            ->when($busca !== '', fn ($q) => $q->where(function ($w) use ($busca) {
                $w->where('nome', 'like', "%{$busca}%")
                  ->orWhere('email', 'like', "%{$busca}%")
                  ->orWhere('mensagem', 'like', "%{$busca}%");
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $novas = MensagemContato::where('status', 'nova')->count();

        return view('admin.contato.mensagens.index', compact('mensagens', 'status', 'assunto', 'busca', 'novas'));
    }

    public function create()
    {
        // Para registrar um contato recebido por telefone, na sede etc.
        $mensagem = new MensagemContato(['status' => 'nova', 'assunto' => MensagemContato::ASSUNTOS[0]]);

        return view('admin.contato.mensagens.create', compact('mensagem'));
    }

    public function store(Request $request)
    {
        MensagemContato::create($this->validar($request));

        return redirect()->route('admin.contato.mensagens.index')->with('success', 'Mensagem registrada.');
    }

    public function edit(MensagemContato $mensagem)
    {
        return view('admin.contato.mensagens.edit', compact('mensagem'));
    }

    public function update(Request $request, MensagemContato $mensagem)
    {
        $mensagem->update($this->validar($request));

        return redirect()->route('admin.contato.mensagens.index')->with('success', 'Mensagem atualizada.');
    }

    public function destroy(MensagemContato $mensagem)
    {
        $mensagem->delete();

        return redirect()->route('admin.contato.mensagens.index')->with('success', 'Mensagem apagada.');
    }

    private function validar(Request $request): array
    {
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        return $request->validate([
            'nome'      => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'  => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'assunto'   => ['required', Rule::in(MensagemContato::ASSUNTOS)],
            'mensagem'  => ['required', 'string', 'max:3000'],
            'status'    => ['required', Rule::in(array_keys(MensagemContato::STATUS))],
            'anotacoes' => ['nullable', 'string', 'max:3000'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
        ]);
    }

    // ---------- Dados exibidos na página (endereço, WhatsApp, e-mail, atendimento, mapa) ----------

    public function dados()
    {
        return view('admin.contato.dados', ['dados' => ContatoDados::atual()]);
    }

    public function salvarDados(Request $request)
    {
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'endereco'    => ['nullable', 'string', 'max:300'],
            'whatsapp'    => ['nullable', 'digits_between:10,13'],
            'email'       => ['nullable', 'email', 'max:255'],
            'atendimento' => ['nullable', 'string', 'max:300'],
            // Só aceita o link "incorporar" do Google Maps (evita colocar página de terceiros no site).
            'mapa_url'    => ['nullable', 'url', 'max:600', 'regex:~^https://www\.google\.com/maps/embed\?~'],
        ], [
            'whatsapp.digits_between' => 'Informe o WhatsApp com DDD.',
            'mapa_url.regex'          => 'Use o link do Google Maps em Compartilhar > Incorporar um mapa (começa com https://www.google.com/maps/embed?).',
        ]);

        ContatoDados::atual()->update($data);

        return redirect()->route('admin.contato.dados.edit')->with('success', 'Dados de contato atualizados.');
    }
}
