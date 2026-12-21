<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Virtual;
use App\Support\Cropper;

class VirtualController extends Controller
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
            ['url'=>route('virtual.index'), 'titulo'=>'Tour virtual'],
        ];

        $vir = Virtual::orderBy('id','DESC')->paginate(5);

        return view('admin.virtual.index', [
            'vir' => $vir,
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
            ['url'=>route('virtual.index'), 'titulo'=>'Tour virtual'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.virtual.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $virtual = Virtual::create($request->all());


        if(!empty($request->file('cover'))){
            $virtual->cover = $request->file('cover')->store('virtual');
            $virtual->save();
        }

        return redirect()->route('virtual.create', compact('virtual'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('virtual.index'), 'titulo'=>'Tour virtual'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$virtual = Virtual::find($id))
            return redirect()->route('virtual.index');
        

        return view('admin.virtual.show', [
            'virtual' => $virtual,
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
            ['url'=>route('virtual.index'), 'titulo'=>'Tour virtual'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$virtual = Virtual::find($id))
            return redirect()->route('virtual.index');
        
        return view('admin.virtual.edit', [
            'virtual' => $virtual,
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
        $virtual = Virtual::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($virtual->cover);
            Cropper::flush($virtual->cover);
            $virtual->cover = '';
        }

        $virtual->update($request->all());

        if(!empty($request->file('cover'))){
            $virtual->cover = $request->file('cover')->store('virtual');
        }

        

        return redirect()->route('virtual.edit', compact('virtual'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$virtual = Virtual::find($id))
            return redirect()->route('virtual.index');

        $virtual->delete();

        return redirect()->route('virtual.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
