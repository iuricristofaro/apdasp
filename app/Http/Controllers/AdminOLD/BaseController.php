<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Base;
use App\Support\Cropper;

class BaseController extends Controller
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
            ['url'=>route('base.index'), 'titulo'=>'Categorias de base'],
        ];

        $bas = Base::orderBy('id','DESC')->paginate(5);

        return view('admin.base.index', [
            'bas' => $bas,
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
            ['url'=>route('base.index'), 'titulo'=>'Categorias de base'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.base.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $base = Base::create($request->all());


        if(!empty($request->file('cover'))){
            $base->cover = $request->file('cover')->store('base');
            $base->save();
        }

        return redirect()->route('base.create', compact('base'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('base.index'), 'titulo'=>'Categorias de base'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$base = Base::find($id))
            return redirect()->route('base.index');
        

        return view('admin.base.show', [
            'base' => $base,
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
            ['url'=>route('base.index'), 'titulo'=>'Categorias de base'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$base = Base::find($id))
            return redirect()->route('base.index');
        
        return view('admin.base.edit', [
            'base' => $base,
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
        $base = Base::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($base->cover);
            Cropper::flush($base->cover);
            $base->cover = '';
        }

        $base->update($request->all());

        if(!empty($request->file('cover'))){
            $base->cover = $request->file('cover')->store('base');
            $base->save();
        }

        

        return redirect()->route('base.edit', compact('base'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$base = Base::find($id))
            return redirect()->route('base.index');

        $base->delete();

        return redirect()->route('base.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
