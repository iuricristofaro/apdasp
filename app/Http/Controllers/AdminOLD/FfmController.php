<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Ffm;
use App\Support\Cropper;

class FfmController extends Controller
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
            ['url'=>route('ffm.index'), 'titulo'=>'Futebol Fem e Masc'],
        ];

        $ff = Ffm::orderBy('id','DESC')->paginate(5);

        return view('admin.ffm.index', [
            'ff' => $ff,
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
            ['url'=>route('ffm.index'), 'titulo'=>'Futebol Fem e Masc'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.ffm.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $ffm = Ffm::create($request->all());


        if(!empty($request->file('cover'))){
            $ffm->cover = $request->file('cover')->store('ffm');
            $ffm->save();
        }

        return redirect()->route('ffm.create', compact('ffm'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('ffm.index'), 'titulo'=>'Futebol Fem e Masc'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$ffm = Ffm::find($id))
            return redirect()->route('ffm.index');
        

        return view('admin.ffm.show', [
            'ffm' => $ffm,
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
            ['url'=>route('ffm.index'), 'titulo'=>'Futebol Fem e Masc'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$ffm = Ffm::find($id))
            return redirect()->route('ffm.index');
        
        return view('admin.ffm.edit', [
            'ffm' => $ffm,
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
        $ffm = Ffm::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($ffm->cover);
            Cropper::flush($ffm->cover);
            $ffm->cover = '';
        }

        $ffm->update($request->all());

        if(!empty($request->file('cover'))){
            $ffm->cover = $request->file('cover')->store('ffm');
            $ffm->save();
        }

        

        return redirect()->route('ffm.edit', compact('ffm'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$ffm = Ffm::find($id))
            return redirect()->route('ffm.index');

        $ffm->delete();

        return redirect()->route('ffm.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
