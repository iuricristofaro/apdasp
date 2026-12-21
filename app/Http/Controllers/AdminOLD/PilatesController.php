<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Pilates;
use App\Support\Cropper;

class PilatesController extends Controller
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
            ['url'=>route('pilates.index'), 'titulo'=>'Pilates'],
        ];

        $pil = Pilates::orderBy('id','DESC')->paginate(5);

        return view('admin.pilates.index', [
            'pil' => $pil,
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
            ['url'=>route('pilates.index'), 'titulo'=>'Pilates'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.pilates.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $pilates = Pilates::create($request->all());


        if(!empty($request->file('cover'))){
            $pilates->cover = $request->file('cover')->store('pilates');
            $pilates->save();
        }

        return redirect()->route('pilates.create', compact('pilates'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('pilates.index'), 'titulo'=>'Pilates'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$pilates = Pilates::find($id))
            return redirect()->route('pilates.index');
        

        return view('admin.pilates.show', [
            'pilates' => $pilates,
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
            ['url'=>route('pilates.index'), 'titulo'=>'Pilates'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$pilates = Pilates::find($id))
            return redirect()->route('pilates.index');
        
        return view('admin.pilates.edit', [
            'pilates' => $pilates,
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
        $pilates = Pilates::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($pilates->cover);
            Cropper::flush($pilates->cover);
            $pilates->cover = '';
        }

        $pilates->update($request->all());

        if(!empty($request->file('cover'))){
            $pilates->cover = $request->file('cover')->store('pilates');
        }

        

        return redirect()->route('pilates.edit', $pilates->id)->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$pilates = Pilates::find($id))
            return redirect()->route('pilates.index');

        $pilates->delete();

        return redirect()->route('pilates.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
