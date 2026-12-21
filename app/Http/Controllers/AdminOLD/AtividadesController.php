<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Atividades;
use App\Support\Cropper;

class AtividadesController extends Controller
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
            ['url'=>route('atividades.index'), 'titulo'=>'Atividades'],
        ];

        $ati = Atividades::orderBy('id','DESC')->paginate(5);

        return view('admin.atividades.index', [
            'ati' => $ati,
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
            ['url'=>route('atividades.index'), 'titulo'=>'Atividades'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.atividades.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $vida = Atividades::create($request->all());


        if(!empty($request->file('cover'))){
            $vida->cover = $request->file('cover')->store('atividades');
            $vida->save();
        }

        return redirect()->route('atividades.create', compact('vida'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('atividades.index'), 'titulo'=>'Atividades'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$vida = Atividades::find($id))
            return redirect()->route('atividades.index');
        

        return view('admin.atividades.show', [
            'vida' => $vida,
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
            ['url'=>route('atividades.index'), 'titulo'=>'Atividades'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$vida = Atividades::find($id))
            return redirect()->route('atividades.index');
        
        return view('admin.atividades.edit', [
            'vida' => $vida,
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
        $vida = Atividades::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($vida->cover);
            Cropper::flush($vida->cover);
            $vida->cover = '';
        }

        $vida->update($request->all());

        if(!empty($request->file('cover'))){
            $vida->cover = $request->file('cover')->store('atividades');
        }

        

        return redirect()->route('atividades.edit', ['vida', $vida])->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$vida = Atividades::find($id))
            return redirect()->route('atividades.index');

        $vida->delete();

        return redirect()->route('atividades.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
