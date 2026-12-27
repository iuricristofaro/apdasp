<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('can:manage_users'),
        ];
    }

    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'users', 'titulo' => 'Usuários'],
        ];

        $users = User::with('roles')->orderBy('id', 'DESC')->paginate(10);

        return view('admin.users.index', compact('users', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'users', 'titulo' => 'Usuários'],
            ['url' => 'create', 'titulo' => 'Novo'],
        ];

        $roles     = Role::orderBy('name')->get();
        $userRoles = [];
        $user      = new User();

        return view('admin.users.create', compact('caminhos', 'roles', 'userRoles', 'user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'cpf'      => ['nullable', 'string', 'max:14', 'unique:users,cpf'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'roles'    => ['nullable', 'array'],
            'roles.*'  => ['exists:roles,id'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ]);

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('users', 'public');
        }

        $user = User::create($data);
        $user->roles()->sync($roles);

        Toast::success('Usuário cadastrado com sucesso!');

        return redirect()->route('users.index');
    }

    public function show(Request $request, $id)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'users', 'titulo' => 'Usuários'],
            ['url' => 'show', 'titulo' => 'Show'],
        ];

        if (! $user = User::with('roles')->find($id)) {
            return redirect()->route('users.index');
        }

        $delete = (bool) $request->get('delete', false);

        return view('admin.users.show', compact('user', 'caminhos', 'delete'));
    }

    public function edit($id)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => route('users.index'), 'titulo' => 'Usuários'],
            ['url' => 'edit', 'titulo' => 'Editar'],
        ];

        if (! $user = User::with('roles')->find($id)) {
            return redirect()->route('users.index');
        }

        $roles     = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'caminhos', 'roles', 'userRoles'));
    }

    public function update(Request $request, $id)
    {
        if (! $user = User::find($id)) {
            return redirect()->route('users.index');
        }

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'cpf'      => ['nullable', 'string', 'max:14', Rule::unique('users', 'cpf')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'roles'    => ['nullable', 'array'],
            'roles.*'  => ['exists:roles,id'],
            'password' => ['nullable', 'confirmed', Password::min(10)->letters()->numbers()],
        ]);

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);   // senha em branco = mantém a atual
        }

        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            $data['image'] = $request->file('image')->store('users', 'public');
        } else {
            unset($data['image']);
        }

        $user->update($data);
        $user->roles()->sync($roles);

        Toast::success('Usuário atualizado com sucesso!');

        return redirect()->route('users.edit', $user->id);
    }

    public function destroy($id)
    {
        if (! $user = User::find($id)) {
            return redirect()->route('users.index');
        }

        if ($user->id === auth()->id()) {
            Toast::error('Você não pode apagar o seu próprio usuário.');

            return redirect()->route('users.index');
        }

        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }

        $user->roles()->detach();
        $user->delete();

        Toast::success('Usuário excluído com sucesso!');

        return redirect()->route('users.index');
    }
}