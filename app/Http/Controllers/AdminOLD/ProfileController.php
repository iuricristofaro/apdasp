<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Jeremykenedy\LaravelToast\Facades\Toast;
use App\Repositories\Contracts\ProfileRepositoryInterface;
use App\Models\User;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{

    private $route = 'profiles';
    private $modelRepository;

    public function __construct(ProfileRepositoryInterface $modelRepository)
    {

        $this->modelRepository = $modelRepository;

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('admin.profiles.index'), 'titulo'=>'Lista de Perfis']
        ];

        $routeName = $this->route;

        $profiles = User::all();

        return view('admin.'.$routeName.'.index', compact('profiles', 'routeName', 'caminhos'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = auth()->user();
        $routeName = $this->route;

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('admin.'.$routeName.'.index'), 'titulo'=>'Lista de Perfis'],
            ['url'=>route('admin.'.$routeName.'.edit', $user->id), 'titulo'=>'Editar Perfil']
        ];

        $pageTitle = 'Editar Perfil';

        return view('admin.'.$routeName.'.edit', compact('user', 'caminhos', 'pageTitle', 'routeName'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'image' => 'nullable|image|max:2048',
            'document' => 'nullable|string|max:15',
            'genre' => 'nullable|in:male,female,other',
            'civil_status' => 'nullable|in:single,married,divorced,widowed,stable_union',
            'carga' => 'nullable|string',
            'date_of_birth' => 'nullable|string|max:10',
            'cep' => 'required|string|size:9',
            'street' => 'nullable|string',
            'neighborhood' => 'nullable|string',
            'number' => 'nullable|string|max:10',
            'complement' => 'nullable|string|max:12',
            'state' => 'nullable|string|max:2',
            'city' => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:15',
            'mobile' => 'nullable|string|max:15',
        ]);

        try {
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store(
                    'profile_images',
                    'public'
                );

                $validatedData['image'] = $imagePath;
            }

            // Consulta o ViaCEP usando somente o CEP
            $response = Http::timeout(5)->get(
                "https://viacep.com.br/ws/{$validatedData['cep']}/json/"
            );

            if ($response->successful()) {
                $address = $response->json();

                if (!isset($address['erro'])) {
                    $validatedData['street'] = $address['logradouro'] ?? $validatedData['street'];
                    $validatedData['neighborhood'] = $address['bairro'] ?? $validatedData['neighborhood'];
                    $validatedData['city'] = $address['localidade'] ?? $validatedData['city'];
                    $validatedData['state'] = $address['uf'] ?? $validatedData['state'];
                }
            }

            $user->update($validatedData);

            Toast::success('Perfil atualizado com sucesso.');

            return redirect()->route(
                'admin.profiles.edit',
                $user->id
            );

        } catch (\Exception $e) {
            Log::error('Erro ao atualizar perfil: ' . $e->getMessage());

            Toast::error(
                'Ocorreu um erro ao atualizar o perfil. Tente novamente.'
            );

            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    

    public function searchCep(string $cep)
    {
        $cep = preg_replace('/\D/', '', $cep);

        if (strlen($cep) !== 8) {
            return response()->json([
                'error' => 'CEP inválido.'
            ], 422);
        }

        try {
            $response = Http::timeout(5)->get(
                "https://viacep.com.br/ws/{$cep}/json/"
            );

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Erro ao consultar o ViaCEP.'
                ], 500);
            }

            $data = $response->json();

            if (!empty($data['erro'])) {
                return response()->json([
                    'error' => 'CEP não encontrado.'
                ], 404);
            }

            return response()->json($data);

        } catch (\Throwable $e) {

            Log::error('Erro ao consultar CEP', [
                'cep' => $cep,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'error' => 'Erro ao consultar CEP.',
                'message' => $e->getMessage(), // remova em produção
            ], 500);
        }
    }


    public function password()
    {   

        $routeName = $this->route;

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('admin.'.$routeName.'.password'), 'titulo'=>'Lista de Senha'],
        ];

        $pageTitle = 'Lista de Senha';
        

        return view('admin.'.$routeName.'.password', compact('caminhos', 'pageTitle', 'routeName'));
    }
    
    public function updatePassword(Request $request, string $id)
    {
        
        $user = auth()->user();

        $validatedData = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        try {
            $user->update([
                'password' => Hash::make($validatedData['password']),
            ]);

            Toast::success('Senha atualizada com sucesso.');
            return redirect()->route('admin.profiles.password', $user->id);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar senha: ' . $e->getMessage());

            Toast::error('Ocorreu um erro ao atualizar a senha. Tente novamente.');
            return redirect()->back();
        }
    }

}
