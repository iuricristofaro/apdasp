<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Parceira;
use App\Support\Cropper;

class ParceiraController extends Controller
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
            ['url'=>route('parceira.index'), 'titulo'=>'Parceira'],
        ];

        $parceiras = Parceira::orderBy('id','DESC')->paginate(5);

        return view('admin.parceira.index', [
            'parceiras' => $parceiras,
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
            ['url'=>route('parceira.index'), 'titulo'=>'Parceira'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.parceira.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $parceira = Parceira::create($request->all());


        if(!empty($request->file('cover'))){
            $parceira->cover = $request->file('cover')->store('parceira');
            $parceira->save();
        }

        return redirect()->route('parceira.create', compact('parceira'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('parceira.index'), 'titulo'=>'Parceira'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$parceira = Parceira::find($id))
            return redirect()->route('parceira.index');
        

        return view('admin.parceira.show', [
            'parceira' => $parceira,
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
            ['url'=>route('parceira.index'), 'titulo'=>'Parceira'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$parceira = Parceira::find($id))
            return redirect()->route('parceira.index');
        
        return view('admin.parceira.edit', [
            'parceira' => $parceira,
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
        $parceira = Parceira::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($parceira->cover);
            Cropper::flush($parceira->cover);
            $parceira->cover = '';
        }

        $parceira->update($request->all());

        if(!empty($request->file('cover'))){
            $parceira->cover = $request->file('cover')->store('parceira');
        }

        

        return redirect()->route('parceira.edit', compact('parceira'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$parceira = Parceira::find($id))
            return redirect()->route('parceira.index');

        $parceira->delete();

        return redirect()->route('parceira.index');
    }
}
