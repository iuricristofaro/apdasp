<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Infra;
use App\Support\Cropper;

class InfraController extends Controller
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
            ['url'=>route('infra.index'), 'titulo'=>'Infraestrutura'],
        ];

        $infras = Infra::orderBy('id','DESC')->paginate(5);

        return view('admin.infra.index', [
            'infras' => $infras,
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
            ['url'=>route('infra.index'), 'titulo'=>'Infraestrutura'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.infra.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $infra = Infra::create($request->all());


        if(!empty($request->file('cover'))){
            $infra->cover = $request->file('cover')->store('infra');
            $infra->save();
        }

        return redirect()->route('infra.create', compact('infra'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('infra.index'), 'titulo'=>'Infraestrutura'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        if (!$infra = Infra::find($id))
            return redirect()->route('infra.index');
        

        return view('admin.infra.show', [
            'infra' => $infra,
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
            ['url'=>route('infra.index'), 'titulo'=>'Infraestrutura'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$infra = Infra::find($id))
            return redirect()->route('infra.index');
        
        return view('admin.infra.edit', [
            'infra' => $infra,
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
        $infra = Infra::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($infra->cover);
            Cropper::flush($infra->cover);
            $infra->cover = '';
        }

        $infra->update($request->all());

        if(!empty($request->file('cover'))){
            $infra->cover = $request->file('cover')->store('infra');
        }

        

        return redirect()->route('infra.edit', compact('infra'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$infra = Infra::find($id))
            return redirect()->route('infra.index');

        $infra->delete();

        return redirect()->route('infra.index');
    }
}
