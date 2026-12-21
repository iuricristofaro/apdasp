<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Videos;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('videos.index'), 'titulo'=>'Videos'],
        ];

        $videos = Videos::orderBy('id','DESC')->paginate(5);

        return view('admin.videos.index', [
            'videos' => $videos,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('videos.index'), 'titulo'=>'Videos'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.videos.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $video = Videos::create($request->all());


        return redirect()->route('videos.create', compact('video'))->with(['message' => 'Cliente cadastrado com sucesso!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('videos.index'), 'titulo'=>'Videos'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$video = Videos::find($id))
            return redirect()->route('videos.index');
        

        return view('admin.videos.show', [
            'videos' => $video,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('videos.index'), 'titulo'=>'Videos'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$video = Videos::find($id))
            return redirect()->route('admin.videos.index');
        
        return view('admin.videos.edit', [
            'videos' => $video,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $video = Videos::find($id);


        $video->update($request->all());

        return redirect()->route('videos.edit', compact('video'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       if (!$video = Videos::find($id))
            return redirect()->route('videos.index');

        $video->delete();

        return redirect()->route('videos.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
