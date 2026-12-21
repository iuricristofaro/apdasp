<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Me;
use Illuminate\Support\Str;

class MeController extends Controller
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
            ['url'=>route('me.index'), 'titulo'=>'Memoria - ME'],
        ];

        $mes = Me::orderBy('id','DESC')->paginate(5);

        return view('admin.memoria.me.index', ['mes' => $mes,'caminhos' => $caminhos]);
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
            ['url'=>route('me.index'), 'titulo'=>'Memoria - ME'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.memoria.me.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $me = Me::create($request->all());

        return redirect()->route('me.create', compact('me'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('me.index'), 'titulo'=>'Memoria - ME'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$me = Me::find($id))
            return redirect()->route('me.index');
        

        return view('admin.memoria.me.show', [ 'me' => $me, 'caminhos' => $caminhos]);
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
            ['url'=>route('me.index'), 'titulo'=>'Memoria - ME'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];
        
        if (!$me = Me::find($id))
            return redirect()->route('me.index');
        
        return view('admin.memoria.me.edit', [ 'me' => $me, 'caminhos' => $caminhos]);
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
        $me = Me::find($id);


        $me->update($request->all());
        

        return redirect()->route('me.edit', compact('me'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$me = Me::find($id))
            return redirect()->route('me.index');

        $me->delete();

        return redirect()->route('me.index');
    }
}
