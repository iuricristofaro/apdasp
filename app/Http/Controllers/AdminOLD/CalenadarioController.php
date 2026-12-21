<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Calenadario;
use App\Support\Cropper;

class CalenadarioController extends Controller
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
            ['url'=>route('calenadario.index'), 'titulo'=>'Calenadario'],
        ];

        $cal = Calenadario::orderBy('id','DESC')->paginate(5);

        return view('admin.calenadario.index', [
            'cal' => $cal,
            'caminhos' => $caminhos,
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
            ['url'=>route('calenadario.index'), 'titulo'=>'Calenadario'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.calenadario.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $calena = Calenadario::create($request->all());


        if(!empty($request->file('cover'))){
            $calena->cover = $request->file('cover')->store('calenadario');
            $calena->save();
        }

        return redirect()->route('calenadario.create', compact('calena'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('calenadario.index'), 'titulo'=>'Calenadario'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$calena = Calenadario::find($id))
            return redirect()->route('calenadario.index');
        

        return view('admin.calenadario.show', [
            'calena' => $calena,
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
            ['url'=>route('calenadario.index'), 'titulo'=>'Calenadario'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$calena = Calenadario::find($id))
            return redirect()->route('calenadario.index');
        
        return view('admin.calenadario.edit', [
            'calena' => $calena,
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
        $calena = Calenadario::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($calena->cover);
            Cropper::flush($calena->cover);
            $calena->cover = '';
        }

        $calena->update($request->all());

        if(!empty($request->file('cover'))){
            $calena->cover = $request->file('cover')->store('calenadario');
            $calena->save();
        }

        

        return redirect()->route('calenadario.edit', $calena->id)->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$calena = Calenadario::find($id))
            return redirect()->route('calenadario.index');

        $calena->delete();

        return redirect()->route('calenadario.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
