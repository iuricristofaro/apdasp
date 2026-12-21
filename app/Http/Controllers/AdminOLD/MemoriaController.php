<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Memoria;
use App\Support\Cropper;


class MemoriaController extends Controller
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
            ['url'=>route('memoria.index'), 'titulo'=>'Memoria'],
        ];

        $memorias = Memoria::orderBy('id','DESC')->paginate(5);

        return view('admin.memoria.index', [
            'memorias' => $memorias,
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
            ['url'=>route('memoria.index'), 'titulo'=>'Memoria'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.memoria.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $memoria = Memoria::create($request->all());


        if(!empty($request->file('cover'))){
            $memoria->cover = $request->file('cover')->store('memoria');
            $memoria->save();
        }

        return redirect()->route('memoria.create', compact('memoria'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('memoria.index'), 'titulo'=>'Memoria'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$memoria = Memoria::find($id))
            return redirect()->route('memoria.index');
        

        return view('admin.memoria.show', [
            'memoria' => $memoria,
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
            ['url'=>route('memoria.index'), 'titulo'=>'Memoria'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$memoria = Memoria::find($id))
            return redirect()->route('memoria.index');
        
        return view('admin.memoria.edit', [
            'memoria' => $memoria,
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
        $memoria = Memoria::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($memoria->cover);
            Cropper::flush($memoria->cover);
            $memoria->cover = '';
        }

        $memoria->update($request->all());

        if(!empty($request->file('cover'))){
            $memoria->cover = $request->file('cover')->store('memoria');
        }

        

        return redirect()->route('memoria.edit', ['memoria', $memoria])->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$memoria = Memoria::find($id))
            return redirect()->route('memoria.index');

        $memoria->delete();

        return redirect()->route('memoria.index');
    }
}
