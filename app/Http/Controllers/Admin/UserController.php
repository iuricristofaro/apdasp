<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Support\Cropper;

class UserController extends Controller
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
            ['url'=>'users', 'titulo'=>'Usuários'],
        ];

        $users = User::orderBy('id','DESC')->paginate(5);

        return view('admin.users.index', [
            'users' => $users,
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
            ['url'=>'users', 'titulo'=>'Usuários'],
            ['url'=>'create', 'titulo'=>'Novo'],
        ];

        return view('admin.users.create', ['caminhos' => $caminhos]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $userCreate = User::create($request->all());


        if(!empty($request->file('cover'))){
            $userCreate->cover = $request->file('cover')->store('user');
            $userCreate->save();
        }

        return redirect()->route('users.create', compact('userCreate'))->with(['message' => 'Cliente cadastrado com sucesso!']);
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
            ['url'=>'users', 'titulo'=>'Usuários'],
            ['url'=>'show', 'titulo'=>'Show'],
        ];

        if (!$user = User::find($id))
            return redirect()->route('users.index');
        

        return view('admin.users.show', [
            'user' => $user,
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
            ['url'=>'users', 'titulo'=>'Usuários'],
            ['url'=>'show', 'titulo'=>'Show'],
        ];

        if (!$user = User::find($id))
            return redirect()->route('users.index');
        
        return view('admin.users.edit', [
            'user' => $user,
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

        $user = User::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($user->cover);
            Cropper::flush($user->cover);
            $user->cover = '';
        }

        $user->update($request->all());

        if(!empty($request->file('cover'))){
            $user->cover = $request->file('cover')->store('user');
        }

        

        return redirect()->route('users.edit', compact('user'))->with(['message' => 'Cliente atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$user = User::find($id))
            return redirect()->route('users.index');

        $user->delete();

        return redirect()->route('users.index');
    }
}
