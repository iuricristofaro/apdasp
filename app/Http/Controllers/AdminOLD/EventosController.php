<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Eventos;
use App\Support\Cropper;

class EventosController extends Controller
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
            ['url'=>route('eventos.index'), 'titulo'=>'Eventos'],
        ];

        $eventos = Eventos::orderBy('id','DESC')->paginate(5);

        return view('admin.eventos.index', [
            'eventos' => $eventos,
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
            ['url'=>route('eventos.index'), 'titulo'=>'Eventos'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.eventos.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $evento = Eventos::create($request->all());


        if(!empty($request->file('cover'))){
            $evento->cover = $request->file('cover')->store('eventos');
            $evento->save();
        }

        return redirect()->route('eventos.create', compact('evento'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('eventos.index'), 'titulo'=>'Eventos'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$evento = Eventos::find($id))
            return redirect()->route('eventos.index');
        

        return view('admin.eventos.show', [
            'evento' => $evento,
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
            ['url'=>route('eventos.index'), 'titulo'=>'Eventos'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$evento = Eventos::find($id))
            return redirect()->route('eventos.index');
        
        return view('admin.eventos.edit', [
            'evento' => $evento,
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
        $evento = Eventos::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($evento->cover);
            Cropper::flush($evento->cover);
            $evento->cover = '';
        }

        $evento->update($request->all());

        if(!empty($request->file('cover'))){
            $evento->cover = $request->file('cover')->store('eventos');
        }

        

        return redirect()->route('eventos.edit', compact('evento'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$evento = Eventos::find($id))
            return redirect()->route('eventos.index');

        $evento->delete();

        return redirect()->route('eventos.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
