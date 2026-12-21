<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Natacao;
use App\Support\Cropper;

class NatacaoController extends Controller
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
            ['url'=>route('natacao.index'), 'titulo'=>'Natação'],
        ];

        $natacoes = Natacao::orderBy('id','DESC')->paginate(5);

        return view('admin.natacao.index', [
            'natacoes' => $natacoes,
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
            ['url'=>route('natacao.index'), 'titulo'=>'Natação'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.natacao.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $natacao = Natacao::create($request->all());


        if(!empty($request->file('cover'))){
            $natacao->cover = $request->file('cover')->store('natacao');
            $natacao->save();
        }

        return redirect()->route('natacao.create', compact('natacao'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('natacao.index'), 'titulo'=>'Natação'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];
        
        if (!$natacao = Natacao::find($id))
            return redirect()->route('natacao.index');
        

        return view('admin.natacao.show', [
            'natacao' => $natacao,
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
            ['url'=>route('natacao.index'), 'titulo'=>'Natação'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$natacao = Natacao::find($id))
            return redirect()->route('natacao.index');
        
        return view('admin.natacao.edit', [
            'natacao' => $natacao,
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
        $natacao = Natacao::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($natacao->cover);
            Cropper::flush($natacao->cover);
            $natacao->cover = '';
        }

        $natacao->update($request->all());

        if(!empty($request->file('cover'))){
            $natacao->cover = $request->file('cover')->store('natacao');
        }

        

        return redirect()->route('natacao.edit', compact('natacao'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$natacao = Natacao::find($id))
            return redirect()->route('natacao.index');

        $natacao->delete();

        return redirect()->route('natacao.index')->with(['message' => 'Delete atualizado com sucesso!']);
    }
}
