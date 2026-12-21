<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Ginastica;
use App\Support\Cropper;


class GinasticaController extends Controller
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
            ['url'=>route('ginastica.index'), 'titulo'=>'Academia de Ginastica'],
            
        ];

        $gi = Ginastica::orderBy('id','DESC')->paginate(5);

        return view('admin.ginastica.index', [
            'gi' => $gi,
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
            ['url'=>route('ginastica.index'), 'titulo'=>'Academia de Ginastica'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
            
        ];

        return view('admin.ginastica.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $ginastica = Ginastica::create($request->all());


        if(!empty($request->file('cover'))){
            $ginastica->cover = $request->file('cover')->store('ginastica');
            $ginastica->save();
        }

        return redirect()->route('ginastica.create', compact('ginastica'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('ginastica.index'), 'titulo'=>'Academia de Ginastica'],
            ['url'=>'Show', 'titulo'=>'Show'],
            
        ];

        if (!$ginastica = Ginastica::find($id))
            return redirect()->route('ginastica.index');
        

        return view('admin.ginastica.show', [
            'ginastica' => $ginastica,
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
            ['url'=>route('ginastica.index'), 'titulo'=>'Academia de Ginastica'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
            
        ];

        if (!$ginastica = Ginastica::find($id))
            return redirect()->route('ginastica.index');
        
        return view('admin.ginastica.edit', [
            'ginastica' => $ginastica,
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
        $ginastica = Ginastica::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($ginastica->cover);
            Cropper::flush($ginastica->cover);
            $ginastica->cover = '';
        }

        $ginastica->update($request->all());

        if(!empty($request->file('cover'))){
            $ginastica->cover = $request->file('cover')->store('ginastica');
        }

        

        return redirect()->route('ginastica.edit', compact('ginastica'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$ginastica = Ginastica::find($id))
            return redirect()->route('ginastica.index');

        $ginastica->delete();

        return redirect()->route('ginastica.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
