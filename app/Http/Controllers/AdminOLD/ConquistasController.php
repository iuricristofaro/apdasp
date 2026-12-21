<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Conquistas;
use App\Support\Cropper;

class ConquistasController extends Controller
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
            ['url'=>route('conquistas.index'), 'titulo'=>'Conquistas'],
        ];

        $con = Conquistas::orderBy('id','DESC')->paginate(5);

        return view('admin.conquista.index', [
            'con' => $con,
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
            ['url'=>route('conquistas.index'), 'titulo'=>'Conquistas'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.conquista.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $conquista = Conquistas::create($request->all());


        if(!empty($request->file('cover'))){
            $conquista->cover = $request->file('cover')->store('conquista');
            $conquista->save();
        }

        return redirect()->route('conquistas.create', compact('conquista'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('conquistas.index'), 'titulo'=>'Conquistas'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$conquista = Conquistas::find($id))
            return redirect()->route('conquistas.index');
        

        return view('admin.conquista.show', [
            'conquista' => $conquista,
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
            ['url'=>route('conquistas.index'), 'titulo'=>'Conquistas'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$conquista = Conquistas::find($id))
            return redirect()->route('conquistas.index');
        
        return view('admin.conquista.edit', [
            'conquista' => $conquista,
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
        $conquista = Conquistas::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($conquista->cover);
            Cropper::flush($conquista->cover);
            $conquista->cover = '';
        }

        $conquista->update($request->all());

        if(!empty($request->file('cover'))){
            $conquista->cover = $request->file('cover')->store('conquista');
            $conquista->save();
        }

        

        return redirect()->route('conquistas.edit', compact('conquista'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$conquista = Conquistas::find($id))
            return redirect()->route('conquistas.index');

        $conquista->delete();

        return redirect()->route('conquistas.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
