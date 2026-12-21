<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Olimpicos;
use App\Support\Cropper;

class OlimpicosController extends Controller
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
            ['url'=>route('olimpicos.index'), 'titulo'=>'Olimpicos'],
        ];
        
        $olimpicos = Olimpicos::orderBy('id','DESC')->paginate(5);

        return view('admin.olimpicos.index', [
            'olimpicos' => $olimpicos,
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
            ['url'=>route('olimpicos.index'), 'titulo'=>'Olimpicos'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.olimpicos.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $olimpico = Olimpicos::create($request->all());


        if(!empty($request->file('cover'))){
            $olimpico->cover = $request->file('cover')->store('olimpicos');
            $olimpico->save();
        }

        return redirect()->route('olimpicos.create', compact('olimpico'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('olimpicos.index'), 'titulo'=>'Olimpicos'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$olimpico = Olimpicos::find($id))
            return redirect()->route('olimpicos.index');
        

        return view('admin.olimpicos.show', [
            'olimpico' => $olimpico,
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
            ['url'=>route('olimpicos.index'), 'titulo'=>'Olimpicos'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$olimpico = Olimpicos::find($id))
            return redirect()->route('olimpicos.index');
        
        return view('admin.olimpicos.edit', [
            'olimpico' => $olimpico,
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
        $olimpico = Olimpicos::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($olimpico->cover);
            Cropper::flush($olimpico->cover);
            $olimpico->cover = '';
        }

        $olimpico->update($request->all());

        if(!empty($request->file('cover'))){
            $olimpico->cover = $request->file('cover')->store('olimpicos');
        }

        

        return redirect()->route('olimpicos.edit', compact('olimpico'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$olimpicos = Olimpicos::find($id))
            return redirect()->route('olimpicos.index');

        $olimpicos->delete();

        return redirect()->route('olimpicos.index')->with(['message' => 'Delete atualizado com sucesso!']);
    }
}
