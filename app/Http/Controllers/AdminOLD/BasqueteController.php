<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Basquete;
use App\Support\Cropper;

class BasqueteController extends Controller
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
            ['url'=>route('basquete.index'), 'titulo'=>'Basquete'],
        ];

        $bas = Basquete::orderBy('id','DESC')->paginate(5);

        return view('admin.basquete.index', [
            'bas' => $bas,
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
            ['url'=>route('basquete.index'), 'titulo'=>'Basquete'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.basquete.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $basquete = Basquete::create($request->all());


        if(!empty($request->file('cover'))){
            $basquete->cover = $request->file('cover')->store('basquete');
            $basquete->save();
        }

        return redirect()->route('basquete.create', compact('basquete'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('basquete.index'), 'titulo'=>'Basquete'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$basquete = Basquete::find($id))
            return redirect()->route('basquete.index');
        

        return view('admin.basquete.show', [
            'basquete' => $basquete,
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
            ['url'=>route('basquete.index'), 'titulo'=>'Basquete'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$basquete = Basquete::find($id))
            return redirect()->route('basquete.index');
        
        return view('admin.basquete.edit', [
            'basquete' => $basquete,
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
        $basquete = Basquete::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($basquete->cover);
            Cropper::flush($basquete->cover);
            $basquete->cover = '';
        }

        $basquete->update($request->all());

        if(!empty($request->file('cover'))){
            $basquete->cover = $request->file('cover')->store('basquete');
        }

        

        return redirect()->route('basquete.edit', compact('basquete'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$basquete = Basquete::find($id))
            return redirect()->route('basquete.index');

        $basquete->delete();

        return redirect()->route('basquete.index')->with(['message' => 'Delete atualizado com sucesso!']);
    }
}
