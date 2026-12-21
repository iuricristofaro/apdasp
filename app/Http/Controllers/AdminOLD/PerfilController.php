<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Support\Cropper;
use LaravelLegends\PtBrValidator\Rules\Cpf;
use Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PerfilController extends Controller
{

    public function __construct(User $user)
    {
        $this->middleware('auth');

		$this->model = $user;
    }

    public function index()
    {
        return view('admin.perfil.index');
    }


    public function profileUpadate(Request $request)
    {
    	$data = $request->all();
    	$user = $this->model->find(auth()->user()->id);

    	$update = $user->update($data);
    	
        if($update)
    	return redirect()->back()->with('success', 'Perfil Atualizada com Sucesso!');
    }

    /**
     * Update the user's profile information.
     */
    
    public function photos()
    {
    	return view('admin.perfil.index');
    }

    public function photosUpdate(Request $request)
    {
    

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
        
       
        $extension = $request->image->extension();
        $nameFile = Str::random(10) . '.' . $extension;

        
        $imagePath = $request->image->storeAs('users', $nameFile, 'public');

        
        auth()->user()->update(['image' => $imagePath]);
        }


        return redirect()->back()->with('success', 'Perfil foram Atualizados com Sucesso!');
    }


    public function password()
    {
    	return view('admin.perfil.index');
    }

    public function passwordUpdate(Request $request)
    {

        $input = $request->all();

        if ($request->filled('password')) {

            $input['password'] = Hash::make($input['password']);

        } else {

            unset($input['password']);

        }

        auth()->user()->update($input);

        return redirect()
                ->route('perfil.index')
                ->with('success', 'Senha Atualizada com Sucesso!');
    }

}
