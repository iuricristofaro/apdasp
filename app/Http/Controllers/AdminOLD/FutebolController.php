<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Futebol;
use App\Support\Cropper;

class FutebolController extends Controller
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
            ['url'=>route('futebol.index'), 'titulo'=>'Futebol'],
        ];

        $fut = Futebol::orderBy('id','DESC')->paginate(5);

        return view('admin.futebol.index', [
            'fut' => $fut,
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
            ['url'=>route('futebol.index'), 'titulo'=>'Futebol'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.futebol.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $futebol = Futebol::create($request->all());


        if(!empty($request->file('cover'))){
            $futebol->cover = $request->file('cover')->store('futebol');
            $futebol->save();
        }

        return redirect()->route('futebol.create', compact('futebol'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('futebol.index'), 'titulo'=>'Futebol'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$futebol = Futebol::find($id))
            return redirect()->route('futebol.index');
        

        return view('admin.futebol.show', [
            'futebol' => $futebol,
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
            ['url'=>route('futebol.index'), 'titulo'=>'Futebol'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$futebol = Futebol::find($id))
            return redirect()->route('futebol.index');
        
        return view('admin.futebol.edit', [
            'futebol' => $futebol,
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
        $futebol = Futebol::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($futebol->cover);
            Cropper::flush($futebol->cover);
            $futebol->cover = '';
        }

        $futebol->update($request->all());

        if(!empty($request->file('cover'))){
            $futebol->cover = $request->file('cover')->store('futebol');
        }

        

        return redirect()->route('futebol.edit', compact('futebol'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$futebol = Futebol::find($id))
            return redirect()->route('futebol.index');

        $futebol->delete();

        return redirect()->route('futebol.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
