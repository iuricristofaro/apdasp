<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Amandor;
use App\Support\Cropper;

class AmandoresController extends Controller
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
            ['url'=>route('amandor.index'), 'titulo'=>'Amandores'],
        ];

        $amandores = Amandor::orderBy('id','DESC')->paginate(5);

        return view('admin.amandor.index', [
            'amandores' => $amandores,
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
            ['url'=>route('amandor.index'), 'titulo'=>'Amandores'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.amandor.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $amandor = Amandor::create($request->all());


        if(!empty($request->file('cover'))){
            $amandor->cover = $request->file('cover')->store('amandor');
            $amandor->save();
        }

        return redirect()->route('amandor.create', compact('amandor'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('amandor.index'), 'titulo'=>'Amandores'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$amandor = Amandor::find($id))
            return redirect()->route('amandor.index');
        

        return view('admin.amandor.show', [
            'amandor' => $amandor,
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
            ['url'=>route('amandor.index'), 'titulo'=>'Amandores'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$amandor = Amandor::find($id))
            return redirect()->route('amandor.index');
        
        return view('admin.amandor.edit', [
            'amandor' => $amandor,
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
        $amandor = Amandor::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($amandor->cover);
            Cropper::flush($amandor->cover);
            $amandor->cover = '';
        }

        $amandor->update($request->all());

        if(!empty($request->file('cover'))){
            $amandor->cover = $request->file('cover')->store('amandor');
        }

        

        return redirect()->route('amandor.edit', compact('amandor'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$amandor = Amandor::find($id))
            return redirect()->route('amandor.index');

        $amandor->delete();

        return redirect()->route('amandor.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
