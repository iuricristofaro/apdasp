<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Horarios;
use Illuminate\Support\Str;

class HorariosController extends Controller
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
            ['url'=>route('horarios.index'), 'titulo'=>'Horários'],
        ];

        $horarios = Horarios::orderBy('id','DESC')->paginate(5);
        

        return view('admin.horarios.index', [
            'horarios' => $horarios,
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
            ['url'=>route('horarios.index'), 'titulo'=>'Horários'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.horarios.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $horario = Horarios::create($request->all());


        if(!empty($request->file('cover'))){
            $horario->cover = $request->file('cover')->store('horarios');
            $horario->save();
        }

        return redirect()->route('horarios.create', compact('horario'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('horarios.index'), 'titulo'=>'Horários'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$horario = Horarios::find($id))
            return redirect()->route('horarios.index');
        

        return view('admin.horarios.show', [
            'horario' => $horario,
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
            ['url'=>route('horarios.index'), 'titulo'=>'Horários'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$horarios = Horarios::find($id))
            return redirect()->route('horarios.index');
        
        return view('admin.horarios.edit', [
            'horarios' => $horarios,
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
        $horario = Horarios::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($horario->cover);
            Cropper::flush($horario->cover);
            $horario->cover = '';
        }

        $horario->update($request->all());

        if(!empty($request->file('cover'))){
            $horario->cover = $request->file('cover')->store('horarios');
        }

        

        return redirect()->route('horarios.edit', compact('horario'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$horario = Horarios::find($id))
            return redirect()->route('horario.index');

        $horario->delete();

        return redirect()->route('horarios.index')->with(['message' => 'Delete atualizado com sucesso!']);
    }
}
