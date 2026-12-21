<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Historia;
use App\Support\Cropper;
use App\Models\Team;


class HistoriaController extends Controller
{

    private $historia;
    
    public function __construct(Historia $historia)
    {
        $this->historia = $historia;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('historia.index'), 'titulo'=>'Historia'],
        ];

        $historias = Historia::orderBy('id','DESC')->paginate(5);

        return view('admin.historia.index', [
            'historias' => $historias,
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
            ['url'=>route('historia.index'), 'titulo'=>'Historia'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.historia.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $historia = Historia::create($request->all());


        if(!empty($request->file('cover'))){
            $historia->cover = $request->file('cover')->store('historia');
            $historia->save();
        }

        if ($request->image) {
            $data['image'] = $request->image->store('historia');
        }

        return redirect()->route('historia.create', compact('historia'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>route('historia.index'), 'titulo'=>'Historia'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$historia = Historia::find($id))
            return redirect()->route('historia.index');
        
        return view('admin.historia.show', [
            'historia' => $historia,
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
            ['url'=>route('historia.index'), 'titulo'=>'Historia'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$historia = Historia::find($id))
            return redirect()->route('historia.index');
        
        return view('admin.historia.edit', [
            'historia' => $historia,
            'caminhos' => $caminhos
        ])->with(['message' => 'Cliente atualizado com sucesso!']);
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
        $data = $request->all();
        $historia = $this->historia->find($id);

        if(!empty($request->file('cover'))){
            Storage::delete($historia->cover);
            Cropper::flush($historia->cover);
            $historia->cover = '';
        }

        $update = $historia->update($data);

        // $historia->update($data);

        if(!empty($request->file('cover'))){
            $historia->cover = $request->file('cover')->store('historia');
        }

        
        if( $update )
            return redirect()->route('historia.edit', ['historia', $historia])->with(['message' => 'Cliente atualizado com sucesso!']);
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(!$historia = Historia::find($id))
            return redirect()->route('historia.index');

        $historia->delete();

        return redirect()->route('historia.index');
    }


    public function team()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('historia.hi.index'), 'titulo'=>'Historia'],
            ['url'=>'Equipe', 'titulo'=>'Equipe'],
        ];

        $teans = Team::orderBy('id','DESC')->paginate(5);

        return view('admin.historia.hi.index', ['teans' => $teans, 'caminhos' => $caminhos]);
    }

    public function TeamCreate()
    {   
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('historia.hi.index'), 'titulo'=>'Historia'],
            ['url'=>'Crair', 'titulo'=>'Crair'],
        ];

        return view('admin.historia.hi.create', compact('caminhos'));
    }

    public function TeamStore(Request $request)
    {

        $team = Team::create($request->all());


        if(!empty($request->file('cover'))){
            $team->cover = $request->file('cover')->store('team');
            $team->save();
        }

        return redirect()->route('historia.hi.create', compact('team'))->with(['message' => 'Cliente cadastrado com sucesso!']);
    }

    public function Teamshow($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('historia.hi.index'), 'titulo'=>'Historia'],
            ['url'=>'Crair', 'titulo'=>'Crair'],
        ];

        if (!$team = Team::find($id))
            return redirect()->route('historia.hi.index');
        
        return view('admin.historia.hi.show', [
            'team' => $team,
            'caminhos' => $caminhos
        ]);
    }

    public function TeamEdit($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('historia.hi.index'), 'titulo'=>'Historia'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        if (!$team = Team::find($id))
            return redirect()->route('historia.hi.index');
        
        return view('admin.historia.hi.edit', [
            'team' => $team,
            'caminhos' => $caminhos
        ]);
    }

    public function TeamUpdate(Request $request, $id)
    {
        $team = Team::find($id);
     
        if(!empty($request->file('cover'))){
            Storage::delete($team->cover);
            Cropper::flush($team->cover);
            $team->cover = '';
        }

        $team->update($request->all());

        if(!empty($request->file('cover'))){
            $team->cover = $request->file('cover')->store('team');
        }
        

        return redirect()->route('historia.hi.edit', ['team', $team])->with(['message' => 'Cliente atualizado com sucesso!']);
    
    }

    public function Teamdestroy($id)
    {
        if(!$team = Team::find($id))
            return redirect()->route('historia.hi.index');

        $team->delete();

        return redirect()->route('historia.hi.index')->with(['message' => 'Delete cadastrado com sucesso!']);
    }

}
