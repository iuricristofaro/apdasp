<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\NoticiaSite;

class NoticiasController extends Controller
{
    public function index()
    {
        $noticias = NoticiaSite::publicadas()->recentes()->paginate(9);

        return view('web.noticias.noticias', compact('noticias'));
    }

    public function show(NoticiaSite $noticia)
    {
        // Notícia oculta ou agendada para o futuro não abre pelo endereço direto.
        abort_unless($noticia->publicada, 404);

        $outras = NoticiaSite::publicadas()
            ->where('id', '!=', $noticia->id)
            ->recentes()
            ->limit(3)
            ->get();

        return view('web.noticias.noticia', compact('noticia', 'outras'));
    }
}
