<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminVideoController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'videos', 'titulo' => 'Vídeos']
        ];

        $videos = Video::ordenados()->paginate(15);

        return view('admin.multimidia.videos.index', compact('videos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'videos', 'titulo' => 'Vídeos'],
            ['url' => 'create', 'titulo' => 'Novo vídeo'],
        ];

        $video = new Video([
            'descricao' => 'Em Libras, com legenda em português.',
            'ordem'     => (Video::max('ordem') ?? 0) + 1,
            'ativo'     => true,
        ]);

        return view('admin.multimidia.videos.create', compact('video', 'caminhos'));
    }

    public function store(Request $request)
    {
        Video::create($this->validar($request));
        Toast::success('Vídeo cadastrado com sucesso!');
        return redirect()->route('admin.multimidia.videos.index');
    }

    public function edit(Video $video)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'videos', 'titulo' => 'Vídeos'],
            ['url' => 'edit', 'titulo' => 'Editar vídeo'],
        ];
        return view('admin.multimidia.videos.edit', compact('video', 'caminhos'));
    }

    public function update(Request $request, Video $video)
    {
        $video->update($this->validar($request));
        Toast::success('Vídeo atualizado com sucesso!');

        return redirect()->route('admin.multimidia.videos.index');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return redirect()->route('admin.multimidia.videos.index')
            ->with('success', 'Vídeo apagado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'    => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'url'       => ['required', 'url', 'max:255', function ($attr, $value, $fail) {
                if (! Video::extrairYoutubeId($value)) {
                    $fail('Informe um link válido do YouTube (youtube.com/watch?v=... ou youtu.be/...).');
                }
            }],
            'ordem'     => ['required', 'integer', 'min:0'],
        ]);

        $data['youtube_id'] = Video::extrairYoutubeId($data['url']);
        $data['ativo']      = $request->boolean('ativo');

        return $data;
    }
}