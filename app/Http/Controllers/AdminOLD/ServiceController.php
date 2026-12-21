<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Support\Cropper;

class ServiceController extends Controller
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
            ['url'=>route('service.index'), 'titulo'=>'Serviços'],
        ];

        $services = Service::orderBy('id','DESC')->paginate(5);

        return view('admin.service.index', [
            'services' => $services,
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
            ['url'=>route('service.index'), 'titulo'=>'Serviços'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.service.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $service = Service::create($request->all());


        if(!empty($request->file('cover'))){
            $service->cover = $request->file('cover')->store('service');
            $service->save();
        }

        return redirect()->route('service.create', compact('service'))->with(['message' => 'Serviços cadastrado com sucesso!']);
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
            ['url'=>route('service.index'), 'titulo'=>'Serviços'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        if (!$service = Service::find($id))
            return redirect()->route('service.index');
        

        return view('admin.service.show', [
            'service' => $service,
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
            ['url'=>route('service.index'), 'titulo'=>'Serviços'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$service = Service::find($id))
            return redirect()->route('service.index');
        
        return view('admin.service.edit', [
            'service' => $service,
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
        $service = Service::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($service->cover);
            Cropper::flush($service->cover);
            $service->cover = '';
        }

        $service->update($request->all());

        if(!empty($request->file('cover'))){
            $service->cover = $request->file('cover')->store('service');
        }

        

        return redirect()->route('service.edit', compact('service'))->with(['message' => 'Serviços atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         if (!$service = Service::find($id))
            return redirect()->route('service.index');

        $service->delete();

        return redirect()->route('service.index');
    }
}
