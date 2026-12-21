<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Atual;
use App\Support\Cropper;

class AtualController extends Controller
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
            ['url'=>route('atual.index'), 'titulo'=>'Administração Atual'],
        ];

        $atuals = Atual::orderBy('id','DESC')->paginate(5);

        return view('admin.atual.index', [
            'atuals' => $atuals,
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
            ['url'=>route('atual.index'), 'titulo'=>'Administração Atual'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.atual.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $atual = Atual::create($request->all());


        if(!empty($request->file('cover'))){
            $atual->cover = $request->file('cover')->store('atual');
            $atual->save();
        }

        return redirect()->route('atual.create', compact('atual'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('atual.index'), 'titulo'=>'Administração Atual'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$atual = Atual::find($id))
            return redirect()->route('atual.index');
        

        return view('admin.atual.show', [
            'atual' => $atual,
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
            ['url'=>route('atual.index'), 'titulo'=>'Administração Atual'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$atual = Atual::find($id))
            return redirect()->route('atual.index');
        
        return view('admin.atual.edit', [
            'atual' => $atual,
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
        $atual = Atual::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($atual->cover);
            Cropper::flush($atual->cover);
            $atual->cover = '';
        }

        $atual->update($request->all());

        if(!empty($request->file('cover'))){
            $atual->cover = $request->file('cover')->store('atual');
            $atual->save();
        }

        

        return redirect()->route('atual.edit', compact('atual'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$atual = Atual::find($id))
            return redirect()->route('atual.index');

        $atual->delete();

        return redirect()->route('atual.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
