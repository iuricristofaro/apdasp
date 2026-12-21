<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Estacionamento;
use App\Support\Cropper;

class EstacionamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $estas = Estacionamento::orderBy('id','DESC')->paginate(5);

        return view('admin.estacionamento.index', [
            'estas' => $estas
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.estacionamento.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $estacionamento = Estacionamento::create($request->all());


        if(!empty($request->file('cover'))){
            $estacionamento->cover = $request->file('cover')->store('estacionamento');
            $estacionamento->save();
        }

        return redirect()->route('estacionamento.create', compact('estacionamento'))->with(['message' => 'Cliente cadastrado com sucesso!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
         if (!$estacionamento = Estacionamento::find($id))
            return redirect()->route('estacionamento.index');
        

        return view('admin.estacionamento.show', [
            'estacionamento' => $estacionamento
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
        if (!$estacionamento = Amandor::find($id))
            return redirect()->route('estacionamento.index');
        
        return view('admin.estacionamento.edit', [
            'estacionamento' => $estacionamento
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
        $estacionamento = Estacionamento::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($estacionamento->cover);
            Cropper::flush($estacionamento->cover);
            $estacionamento->cover = '';
        }

        $estacionamento->update($request->all());

        if(!empty($request->file('cover'))){
            $estacionamento->cover = $request->file('cover')->store('estacionamento');
        }

        

        return redirect()->route('estacionamento.edit', compact('estacionamento'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$estacionamento = Estacionamento::find($id))
            return redirect()->route('estacionamento.index');

        $estacionamento->delete();

        return redirect()->route('estacionamento.index');
    }
}
