<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\PermissionRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jeremykenedy\LaravelToast\Facades\Toast;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller
{

    private $modelRepository;

    private $perPage = 10;

    private $route = 'permissions';

    private $search = ['name','description'];

    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('can:permission-list',   only: ['index', 'show']),
            new Middleware('can:permission-create', only: ['create', 'store']),
            new Middleware('can:permission-edit',   only: ['edit', 'update']),
            new Middleware('can:permission-delete', only: ['destroy']),
        ];
    }

    public function __construct(PermissionRepositoryInterface $modelRepository)
    {
        $this->modelRepository = $modelRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, PermissionRepositoryInterface $modelRepository)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('permissions.index'), 'titulo'=>'Lista de Permissão']
            
        ];

        $columnList = ['id' => 'ID', 'name' => 'Nome', 'description' => 'Descrição', 'created_at' => 'Criado em', 'updated_at' => 'Atualizado em'];
        $pageTitle = 'Todos de Permissão';
        $criar = 'Adicionar Permissão';
        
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
            ['url'=>route('permissions.index'), 'titulo'=>'Lista de Permissão'],
            ['url'=>route('permissions.create'), 'titulo'=>'Criar Permissão']
        ];

        $pageTitle = 'Criar Permissão';
        
        $routeName = $this->route;

        return view('admin.'.$routeName.'.create', compact('caminhos', 'pageTitle', 'routeName'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionRepositoryInterface $modelRepository, Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $data = $request->all();
            $this->modelRepository->create($data);

            Toast::success('Permissião criado com sucesso!');
            return redirect()->route('permissions.create');
        } catch (\Exception $e) {
            Log::error('Erro ao criar Permissão: ' . $e->getMessage());
            Toast::error('Erro ao criar Permissão. Tente novamente.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PermissionRepositoryInterface $modelRepository, string $id, Request $request)
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('permissions.index'), 'titulo'=>'Lista de Permissão'],
            ['url'=>route('permissions.show', $id), 'titulo'=>'Detalhes do Permissão']
        ];

        $pageTitle = 'Detalhes do Permissão';
        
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
            ['url'=>route('permissions.index'), 'titulo'=>'Lista de Permissão'],
            ['url'=>route('permissions.edit', $id), 'titulo'=>'Editar Permissão']
        ];

        $pageTitle = 'Editar Permissão';
        
        $routeName = $this->route;

        $data = $this->modelRepository->findWhereLike(['id'], $id)->first();

        return view('admin.'.$routeName.'.edit', compact('caminhos', 'pageTitle', 'routeName', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionRepositoryInterface $modelRepository, Request $request, string $id)
    {

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        
        try {
            $data = $request->all();
            $permisson = $this->modelRepository->findWhereLike(['id'], $id)->first();

            if (!$permisson) {
                Toast::error('Permissão não encontrado.');
                return redirect()->back();
            }

            $permisson->update($data);

            Toast::success('Permissão atualizado com sucesso!');
            return redirect()->route('permissions.edit', $id);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar Permissão: ' . $e->getMessage());
            Toast::error('Erro ao atualizar Permissão. Tente novamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PermissionRepositoryInterface $modelRepository, string $id)
    {
        try {
            $data = $this->modelRepository->findWhereLike(['id'], $id)->first();

            if (!$data) {
                Toast::error('Permissão não encontrado.');
                return redirect()->back();
            }

            $data->delete();

            Toast::success('Permissão excluído com sucesso!');
            return redirect()->route('permissions.index');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir Permissião: ' . $e->getMessage());
            Toast::error('Erro ao excluir Permissião. Tente novamente.');
            return redirect()->back();
        }

    }
}
