<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Downloads;
use App\Support\Cropper;

class DownloadsController extends Controller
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
            ['url'=>route('downloads.index'), 'titulo'=>'Downloads'],
        ];

        $dow = Downloads::orderBy('id','DESC')->paginate(5);

        return view('admin.downloads.index', [
            'dow' => $dow,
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
            ['url'=>route('downloads.index'), 'titulo'=>'Downloads'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.downloads.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $downloads = Downloads::create($request->all());

        return redirect()->route('downloads.create', compact('downloads'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('downloads.index'), 'titulo'=>'Downloads'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$downloads = Downloads::find($id))
            return redirect()->route('downloads.index');
        

        return view('admin.downloads.show', [
            'downloads' => $downloads,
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
            ['url'=>route('downloads.index'), 'titulo'=>'Downloads'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$downloads = Downloads::find($id))
            return redirect()->route('downloads.index');
        
        return view('admin.downloads.edit', [
            'downloads' => $downloads,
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
        $downloads = Downloads::find($id);

        $downloads->update($request->all());

        return redirect()->route('downloads.edit', $downloads->id)->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$downloads = Downloads::find($id))
            return redirect()->route('downloads.index');

        $downloads->delete();

        return redirect()->route('downloads.index')->with(['message' => 'Cliente atualizado com sucesso!']);
    }
}
