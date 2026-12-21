<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Lazer;
use App\Support\Cropper;

class LazerController extends Controller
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
            ['url'=>route('lazer.index'), 'titulo'=>'Lazer e Recreação'],
        ];

        $lazers = Lazer::orderBy('id','DESC')->paginate(5);

        return view('admin.lazer.index', [
            'lazers' => $lazers,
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
            ['url'=>route('lazer.index'), 'titulo'=>'Lazer e Recreação'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.lazer.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $lazer = Lazer::create($request->all());


        if(!empty($request->file('cover'))){
            $lazer->cover = $request->file('cover')->store('lazer');
            $lazer->save();
        }

        return redirect()->route('lazer.create', compact('lazer'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('lazer.index'), 'titulo'=>'Lazer e Recreação'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$lazer = Lazer::find($id))
            return redirect()->route('lazer.index');
        

        return view('admin.lazer.show', [
            'lazer' => $lazer,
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
            ['url'=>route('lazer.index'), 'titulo'=>'Lazer e Recreação'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$lazer = Lazer::find($id))
            return redirect()->route('lazer.index');
        
        return view('admin.lazer.edit', [
            'lazer' => $lazer,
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
        $lazer = Lazer::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($lazer->cover);
            Cropper::flush($lazer->cover);
            $lazer->cover = '';
        }

        $lazer->update($request->all());

        if(!empty($request->file('cover'))){
            $lazer->cover = $request->file('cover')->store('lazer');
        }

        

        return redirect()->route('lazer.edit', compact('lazer'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$lazer = Lazer::find($id))
            return redirect()->route('lazer.index');

        $lazer->delete();

        return redirect()->route('lazer.index')->with(['message' => 'Delete atualizado com sucesso!']);
    }
}
