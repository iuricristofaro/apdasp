<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\At;
use Illuminate\Support\Str;

class AtController extends Controller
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
            ['url'=>route('at.index'), 'titulo'=>'Administração Atual - At'],
        ];

        $ats = At::orderBy('id','DESC')->paginate(5);

        return view('admin.atual.at.index', [
            'ats' => $ats,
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
            ['url'=>route('at.index'), 'titulo'=>'Administração Atual - At'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.atual.at.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $at = At::create($request->all());

        return redirect()->route('at.create', compact('at'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('at.index'), 'titulo'=>'Administração Atual - At'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$at = At::find($id))
            return redirect()->route('at.index');
        

        return view('admin.atual.at.show', [
            'at' => $at,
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
            ['url'=>route('at.index'), 'titulo'=>'Administração Atual - At'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$at = At::find($id))
            return redirect()->route('at.index');
        
        return view('admin.atual.at.edit', [
            'at' => $at,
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
        $at = At::find($id);


        $at->update($request->all());
        

        return redirect()->route('at.edit', compact('at'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$at = At::find($id))
            return redirect()->route('at.index');

        $at->delete();

        return redirect()->route('at.index');
    }
}
