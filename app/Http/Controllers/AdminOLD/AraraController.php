<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Arara;
use App\Support\Cropper;

class AraraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('arara.index'), 'titulo'=>'Lojas Arara'],
        ];

        $araras = Arara::orderBy('id','DESC')->paginate(5);

        return view('admin.arara.index', [
            'araras' => $araras,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('arara.index'), 'titulo'=>'Lojas Arara'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.arara.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $arara = Arara::create($request->all());


        if(!empty($request->file('cover'))){
            $arara->cover = $request->file('cover')->store('arara');
            $arara->save();
        }

        return redirect()->route('arara.create', compact('arara'))->with(['message' => 'Cliente cadastrado com sucesso!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('arara.index'), 'titulo'=>'Lojas Arara'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$arara = Arara::find($id))
            return redirect()->route('arara.index');
        

        return view('admin.arara.show', [
            'arara' => $arara,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('arara.index'), 'titulo'=>'Lojas Arara'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$arara = Arara::find($id))
            return redirect()->route('arara.index');
        
        return view('admin.arara.edit', [
            'arara' => $arara,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $arara = Arara::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($arara->cover);
            Cropper::flush($arara->cover);
            $arara->cover = '';
        }

        $arara->update($request->all());

        if(!empty($request->file('cover'))){
            $arara->cover = $request->file('cover')->store('arara');
            $arara->save();
        }

        

        return redirect()->route('arara.edit', ['arara', $arara])->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!$arara = Arara::find($id))
            return redirect()->route('arara.index');

        $arara->delete();

        return redirect()->route('arara.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
