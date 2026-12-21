<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Idolos;
use App\Support\Cropper;

class IdolosController extends Controller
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
            ['url'=>route('idolos.index'), 'titulo'=>'Idolos'],
        ];

        $id = Idolos::orderBy('id','DESC')->paginate(5);

        return view('admin.idolos.index', [
            'id' => $id,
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
            ['url'=>route('idolos.index'), 'titulo'=>'Idolos'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.idolos.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $idolos = Idolos::create($request->all());


        if(!empty($request->file('cover'))){
            $idolos->cover = $request->file('cover')->store('idolos');
            $idolos->save();
        }

        return redirect()->route('idolos.create', compact('idolos'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('idolos.index'), 'titulo'=>'Idolos'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$idolos = Idolos::find($id))
            return redirect()->route('idolos.index');
        

        return view('admin.idolos.show', [
            'idolos' => $idolos,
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
            ['url'=>route('idolos.index'), 'titulo'=>'Idolos'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$idolos = Idolos::find($id))
            return redirect()->route('idolos.index');
        
        return view('admin.idolos.edit', [
            'idolos' => $idolos,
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
        
        $idolo = Idolos::findOrFail($id);

        if ($request->hasFile('cover')) {
            
            if ($idolo->cover) {
                Storage::delete($idolo->cover);
                Cropper::flush($idolo->cover);
            }
            
            
            $path = $request->file('cover')->store('idolos');
            
            
            $data = $request->all();
            $data['cover'] = $path;
        } else {
            $data = $request->except('cover'); 
        }

        $idolo->update($data);

        return redirect()->route('idolos.edit', ['idolo' => $idolo->id])
            ->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$idolos = Idolos::find($id))
            return redirect()->route('idolos.index');

        $idolos->delete();

        return redirect()->route('idolos.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
