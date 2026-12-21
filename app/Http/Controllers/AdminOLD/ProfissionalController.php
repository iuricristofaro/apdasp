<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Profissional;
use App\Support\Cropper;

class ProfissionalController extends Controller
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
            ['url'=>route('profissonal.index'), 'titulo'=>'Profissional'],
        ];

        $profissional = Profissional::orderBy('id','DESC')->paginate(5);

        return view('admin.prof.index', [
            'profissional' => $profissional,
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
            ['url'=>route('profissonal.index'), 'titulo'=>'Profissional'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.prof.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $prof = Profissional::create($request->all());


        if(!empty($request->file('cover'))){
            $prof->cover = $request->file('cover')->store('prof');
            $prof->save();
        }

        return redirect()->route('profissonal.create')->with(['message' => 'Cliente atualizado com sucesso!']);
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
            ['url'=>route('profissonal.index'), 'titulo'=>'Profissional'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$prof = Profissional::find($id))
            return redirect()->route('profissonal.index');
        

        return view('admin.prof.show', [
            'prof' => $prof,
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
            ['url'=>route('profissonal.index'), 'titulo'=>'Profissional'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$prof = Profissional::find($id))
            return redirect()->route('profissonal.index');
        
        return view('admin.prof.edit', [
            'prof' => $prof,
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
        $prof = Profissional::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($prof->cover);
            Cropper::flush($prof->cover);
            $prof->cover = '';
        }

        $prof->update($request->all());

        if(!empty($request->file('cover'))){
            $prof->cover = $request->file('cover')->store('prof');
            $prof->save();
        }

        

        return redirect()->route('profissonal.edit', ['prof', $prof])->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$prof = Profissional::find($id))
            return redirect()->route('profissonal.index');

        $prof->delete();

        return redirect()->route('profissonal.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
