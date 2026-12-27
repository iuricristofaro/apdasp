<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FutebolMidia;
use App\Support\Imagens;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminFotosVideosController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'fotosevideos', 'titulo' => 'Fotos e vídeos']
        ];

        $tipo = $request->query('tipo');

        $midias = FutebolMidia::query()
            ->when(array_key_exists((string) $tipo, FutebolMidia::TIPOS), fn ($q) => $q->tipo($tipo))
            ->ordenados()
            ->paginate(20)
            ->withQueryString();

        return view('admin.futebol.midias.index', compact('midias', 'tipo', 'caminhos'));
    }

    public function create(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'fotosevideos', 'titulo' => 'Fotos e vídeos'],
            ['url' => 'fotosevideos', 'titulo' => 'Novo Fotos e vídeos'],
        ];

        $tipoInicial = $request->query('tipo') === 'video' ? 'video' : 'foto';
        $midia = new FutebolMidia(['tipo' => $tipoInicial, 'ativo' => true, 'ordem' => 0]);

        return view('admin.futebol.midias.create', compact('midia','caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('imagem')) {
            $data = array_merge($data, $this->salvarImagem($request));
        }

        FutebolMidia::create($data);

        return redirect()->route('admin.futebol.midias.index')->with('success', 'Item cadastrado.');
    }

    public function edit(FutebolMidia $midia)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'fotosevideos', 'titulo' => 'Fotos e vídeos'],
            ['url' => 'fotosevideos', 'titulo' => 'Editar Fotos e vídeos'],
        ];

        return view('admin.futebol.midias.edit', compact('midia','caminhos'));
    }

    public function update(Request $request, FutebolMidia $midia)
    {
        $data = $this->validar($request, $midia);

        if ($request->hasFile('imagem')) {
            Imagens::apagar($midia->imagem, $midia->miniatura);
            $data = array_merge($data, $this->salvarImagem($request));
        } elseif ($data['tipo'] === 'video' && $request->boolean('remover_imagem')) {
            Imagens::apagar($midia->imagem, $midia->miniatura);
            $data['imagem'] = null;
            $data['miniatura'] = null;
        }

        // Troca de vídeo para foto sem imagem nova não é permitida (validado); troca de foto para vídeo mantém a imagem como capa.
        $midia->update($data);

        return redirect()->route('admin.futebol.midias.index')->with('success', 'Item atualizado.');
    }

    public function destroy(FutebolMidia $midia)
    {
        Imagens::apagar($midia->imagem, $midia->miniatura);
        $midia->delete();

        return redirect()->route('admin.futebol.midias.index')->with('success', 'Item apagado.');
    }

    private function salvarImagem(Request $request): array
    {
        $arquivos = Imagens::salvarComMiniatura($request->file('imagem'), 'futebol-midias', 1600, 600);

        return ['imagem' => $arquivos['imagem'], 'miniatura' => $arquivos['miniatura']];
    }

    private function validar(Request $request, ?FutebolMidia $atual = null): array
    {
        $tipo = $request->input('tipo');
        // Foto precisa de imagem: obrigatória ao criar, ou ao editar um item que ainda não tem.
        $imagemObrigatoria = $tipo === 'foto' && (! $atual || ! $atual->imagem);

        $data = $request->validate([
            'tipo'      => ['required', Rule::in(array_keys(FutebolMidia::TIPOS))],
            'titulo'    => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string', 'max:200'],
            'video_url' => ['nullable', 'required_if:tipo,video', 'url', 'max:300'],
            'ordem'     => ['nullable', 'integer', 'min:0', 'max:9999'],
            'imagem'    => [$imagemObrigatoria ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'video_url.required_if' => 'Informe o link do vídeo.',
            'video_url.url'         => 'Informe um link completo, começando com https://',
            'imagem.required'       => 'Envie a foto.',
            'imagem.image'          => 'Envie uma imagem (JPG, PNG ou WebP).',
            'imagem.mimes'          => 'Envie uma imagem (JPG, PNG ou WebP).',
            'imagem.max'            => 'A imagem pode ter no máximo 5 MB.',
            'imagem.uploaded'       => 'Não foi possível enviar a imagem. Tente uma menor (até 5 MB).',
        ]);

        unset($data['imagem']); // arquivo tratado em salvarImagem()

        if ($data['tipo'] === 'foto') {
            $data['descricao'] = null;
            $data['video_url'] = null;
        }

        $data['ordem'] = $data['ordem'] ?? 0;
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}
