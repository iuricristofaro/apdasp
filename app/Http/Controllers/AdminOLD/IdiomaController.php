<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Idioma;
use App\Support\Cropper;


class IdiomaController extends Controller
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
            ['url'=>route('idioma.index'), 'titulo'=>'Escola de idioma'],
        ];

        $idio = Idioma::orderBy('id','DESC')->paginate(5);

        return view('admin.idioma.index', [
            'idio' => $idio,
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
            ['url'=>route('idioma.index'), 'titulo'=>'Escola de idioma'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.idioma.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $idioma = Idioma::create($request->all());


        if(!empty($request->file('cover'))){
            $idioma->cover = $request->file('cover')->store('idioma');
            $idioma->save();
        }

        return redirect()->route('idioma.create', compact('idioma'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('idioma.index'), 'titulo'=>'Escola de idioma'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$idioma = Idioma::find($id))
            return redirect()->route('idioma.index');
        

        return view('admin.idioma.show', [
            'idioma' => $idioma,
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
            ['url'=>route('idioma.index'), 'titulo'=>'Escola de idioma'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$idioma = Idioma::find($id))
            return redirect()->route('idioma.index');
        
        return view('admin.idioma.edit', [
            'idioma' => $idioma,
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
        $idioma = Idioma::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($idioma->cover);
            Cropper::flush($idioma->cover);
            $idioma->cover = '';
        }

        $idioma->update($request->all());

        if(!empty($request->file('cover'))){
            $idioma->cover = $request->file('cover')->store('idioma');
        }

        

        return redirect()->route('idioma.edit', compact('idioma'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$idioma = Idioma::find($id))
            return redirect()->route('idioma.index');

        $idioma->delete();

        return redirect()->route('idioma.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
