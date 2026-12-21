<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Contracts\PermissionRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jeremykenedy\LaravelToast\Facades\Toast;

class RoleController extends Controller
{

    private $modelRepository, $modelPermission;

    private $perPage = 10;

    private $route = 'roles';

    private $search = ['name','description'];

    public function __construct(RoleRepositoryInterface $modelRepository, PermissionRepositoryInterface $modelPermission)
    {
        $this->modelRepository = $modelRepository;
        $this->modelPermission = $modelPermission;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(RoleRepositoryInterface $modelRepository)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('roles.index'), 'titulo'=>'Lista de Role']
            
        ];

        $columnList = ['id' => 'ID', 'name' => 'Nome', 'description' => 'Descrição', 'created_at' => 'Criado em', 'updated_at' => 'Atualizado em'];
        $pageTitle = 'Todos de Role';
        $criar = 'Adicionar Role';
        
        $search = "";
        if(isset($request->search)){
          $search = $request->search;
          $data = $modelRepository->findWhereLike($this->search, $search, 'id', 'DESC');
        }else{
           $data = $modelRepository->orderBy('id', 'desc')->paginate(perPage: $this->perPage);
        }

        
        $routeName = $this->route;

        return view('admin.'.$routeName.'.index', compact('data', 'caminhos', 'pageTitle', 'search', 'routeName', 'columnList', 'criar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('roles.index'), 'titulo'=>'Lista de Role'],
            ['url'=>route('roles.create'), 'titulo'=>'Criar Role']
        ];

        $pageTitle = 'Criar Role';

        $permissions = $this->modelPermission->all('name', 'ASC');
        
        $routeName = $this->route;

        return view('admin.'.$routeName.'.create', compact('caminhos', 'pageTitle', 'routeName', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRepositoryInterface $modelRepository, Request $request)
    {

        try {
            $data = $request->all();
            $this->modelRepository->create($data);

            Toast::success('Permissião criado com sucesso!');
            return redirect()->route('roles.create');
        } catch (\Exception $e) {
            Log::error('Erro ao criar Role: ' . $e->getMessage());
            Toast::error('Erro ao criar Role. Tente novamente.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RoleRepositoryInterface $modelRepository, string $id, Request $request)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('roles.index'), 'titulo'=>'Lista de Role'],
            ['url'=>route('roles.show', $id), 'titulo'=>'Detalhes do Role']
        ];

        $pageTitle = 'Detalhes do Role';
        
        $routeName = $this->route;

        $data = $this->modelRepository->findWhereLike(['id'], $id)->first();

        $delete = false; 
        if ($request->get('delete') ?? false) {
            $delete = true; 
        }

        return view('admin.'.$routeName.'.show', compact('caminhos', 'pageTitle', 'routeName', 'data', 'delete'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('roles.index'), 'titulo'=>'Lista de Role'],
            ['url'=>route('roles.edit', $id), 'titulo'=>'Editar Role']
        ];

        $pageTitle = 'Editar Role';
        
        $routeName = $this->route;
        $permissions = $this->modelPermission->all('name', 'ASC');

        $data = $this->modelRepository->findWhereLike(['id'], $id)->first();

        return view('admin.'.$routeName.'.edit', compact('caminhos', 'pageTitle', 'routeName', 'data', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRepositoryInterface $modelRepository, Request $request, string $id)
    {
        $role = $modelRepository->find($id);

        if (!$role) {
            Toast::error('Role não encontrado.');
            return redirect()->back();
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:roles,name,' . $id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        try {
            $modelRepository->update($id, $validated);

            Toast::success('Role atualizado com sucesso!');
            return redirect()->route('roles.edit', $id);

        } catch (\Exception $e) {
            Log::error('Erro ao atualizar Role: ' . $e->getMessage());
            Toast::error('Erro ao atualizar Role. Tente novamente.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoleRepositoryInterface $modelRepository, string $id)
    {
        try {
            $data = $this->modelRepository->findWhereLike(['id'], $id)->first();

            if (!$data) {
                Toast::error('Role não encontrado.');
                return redirect()->back();
            }

            $data->delete();

            Toast::success('Role excluído com sucesso!');
            return redirect()->route('roles.index');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir Permissião: ' . $e->getMessage());
            Toast::error('Erro ao excluir Permissião. Tente novamente.');
            return redirect()->back();
        }

    }
}
