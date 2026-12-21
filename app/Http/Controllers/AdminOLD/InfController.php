<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inf;
use Illuminate\Support\Str;

class InfController extends Controller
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
            ['url'=>route('inf.index'), 'titulo'=>'Infraestrutura - Inf'],
        ];

        $infs = Inf::orderBy('id','DESC')->paginate(5);

        return view('admin.infra.inf.index', [
            'infs' => $infs,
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
            ['url'=>route('inf.index'), 'titulo'=>'Infraestrutura - Inf'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.infra.inf.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $inf = Inf::create($request->all());

        return redirect()->route('inf.create', compact('inf'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('inf.index'), 'titulo'=>'Infraestrutura - Inf'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];
        
        if (!$inf = Inf::find($id))
            return redirect()->route('inf.index');
        

        return view('admin.infra.inf.show', [
            'inf' => $inf,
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
            ['url'=>route('inf.index'), 'titulo'=>'Infraestrutura - Inf'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$inf = Inf::find($id))
            return redirect()->route('inf.index');
        
        return view('admin.infra.inf.edit', [
            'inf' => $inf,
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
        $inf = Inf::find($id);


        $inf->update($request->all());
        

        return redirect()->route('inf.edit', compact('inf'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$inf = Inf::find($id))
            return redirect()->route('inf.index');

        $inf->delete();

        return redirect()->route('inf.index');
    }
}
