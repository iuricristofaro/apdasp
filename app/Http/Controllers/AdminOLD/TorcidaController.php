<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Torcida;
use App\Support\Cropper;

class TorcidaController extends Controller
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
            ['url'=>route('torcida.index'), 'titulo'=>'Torcida Arara'],
        ];

        $tor = Torcida::orderBy('id','DESC')->paginate(5);

        return view('admin.torcida.index', [
            'tor' => $tor,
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
            ['url'=>route('torcida.index'), 'titulo'=>'Torcida Arara'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.torcida.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $torcida = Torcida::create($request->all());


        if(!empty($request->file('cover'))){
            $torcida->cover = $request->file('cover')->store('torcida');
            $torcida->save();
        }

        return redirect()->route('torcida.create', compact('torcida'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('torcida.index'), 'titulo'=>'Torcida Arara'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$torcida = Torcida::find($id))
            return redirect()->route('torcida.index');
        

        return view('admin.torcida.show', [
            'torcida' => $torcida,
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
            ['url'=>route('torcida.index'), 'titulo'=>'Torcida Arara'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$torcida = Torcida::find($id))
            return redirect()->route('torcida.index');
        
        return view('admin.torcida.edit', [
            'torcida' => $torcida,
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
        $torcida = Torcida::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($torcida->cover);
            Cropper::flush($torcida->cover);
            $torcida->cover = '';
        }

        $torcida->update($request->all());

        if(!empty($request->file('cover'))){
            $torcida->cover = $request->file('cover')->store('torcida');
            $torcida->save();
        }

        

        return redirect()->route('torcida.edit', compact('torcida'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$torcida = Torcida::find($id))
            return redirect()->route('torcida.index');

        $torcida->delete();

        return redirect()->route('torcida.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
