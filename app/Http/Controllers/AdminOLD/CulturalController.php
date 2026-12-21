<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Cultural;
use App\Support\Cropper;

class CulturalController extends Controller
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
            ['url'=>route('cultural.index'), 'titulo'=>'Cultural'],
        ];

        $culturals = Cultural::orderBy('id','DESC')->paginate(5);

        return view('admin.cultural.index', [
            'culturals' => $culturals,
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
            ['url'=>route('cultural.index'), 'titulo'=>'Cultural'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.cultural.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $cultural = Cultural::create($request->all());


        if(!empty($request->file('cover'))){
            $cultural->cover = $request->file('cover')->store('cultural');
            $cultural->save();
        }

        return redirect()->route('cultural.create', compact('cultural'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('cultural.index'), 'titulo'=>'Cultural'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$cultural = Cultural::find($id))
            return redirect()->route('cultural.index');
        

        return view('admin.cultural.show', [
            'cultural' => $cultural,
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
            ['url'=>route('cultural.index'), 'titulo'=>'Cultural'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$cultural = Cultural::find($id))
            return redirect()->route('cultural.index');
        
        return view('admin.cultural.edit', [
            'cultural' => $cultural,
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
        $cultural = Cultural::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($cultural->cover);
            Cropper::flush($cultural->cover);
            $cultural->cover = '';
        }

        $cultural->update($request->all());

        if(!empty($request->file('cover'))){
            $cultural->cover = $request->file('cover')->store('cultural');
        }

        

        return redirect()->route('cultural.edit', compact('cultural'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$cultural = Cultural::find($id))
            return redirect()->route('cultural.index');

        $cultural->delete();

        return redirect()->route('cultural.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
