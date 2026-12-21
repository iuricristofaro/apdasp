<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Secretaria;
use App\Support\Cropper;

class SecretariaController extends Controller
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
            ['url'=>route('secretaria.index'), 'titulo'=>'Secretaria'],
        ];

        $sec = Secretaria::orderBy('id','DESC')->paginate(5);

        return view('admin.secretaria.index', [
            'sec' => $sec,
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
            ['url'=>route('secretaria.index'), 'titulo'=>'Secretaria'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.secretaria.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $secretaria = Secretaria::create($request->all());


        if(!empty($request->file('cover'))){
            $secretaria->cover = $request->file('cover')->store('secretaria');
            $secretaria->save();
        }

        return redirect()->route('secretaria.create', compact('secretaria'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('secretaria.index'), 'titulo'=>'Secretaria'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$secretaria = Secretaria::find($id))
            return redirect()->route('secretaria.index');
        

        return view('admin.secretaria.show', [
            'secretaria' => $secretaria,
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
            ['url'=>route('secretaria.index'), 'titulo'=>'Secretaria'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$secretaria = Secretaria::find($id))
            return redirect()->route('secretaria.index');
        
        return view('admin.secretaria.edit', [
            'secretaria' => $secretaria,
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
        $secretaria = Secretaria::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($secretaria->cover);
            Cropper::flush($secretaria->cover);
            $secretaria->cover = '';
        }

        $secretaria->update($request->all());

        if(!empty($request->file('cover'))){
            $secretaria->cover = $request->file('cover')->store('secretaria');
        }

        

        return redirect()->route('secretaria.edit', $secretaria->id)->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$secretaria = Secretaria::find($id))
            return redirect()->route('secretaria.index');

        $secretaria->delete();

        return redirect()->route('secretaria.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
