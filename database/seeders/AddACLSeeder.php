<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class AddACLSeeder extends Seeder
{
    public function run(): void
    {
        // Usuários (buscar por e-mail, não por ID fixo)
        $userAdmin = User::where('email', 'iuricristofaro@gmail.com')->first();
        $userGerente = User::where('email', 'amandacristofaro@gmail.com')->first();

        if (!$userAdmin || !$userGerente) {
            $this->command->warn('Usuários fixos não encontrados. Rode o UserSeeder primeiro.');
            return;
        }

        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Administrator role']);
        $gerenteRole = Role::firstOrCreate(['name' => 'gerente'], ['description' => 'Gerente role']);

        $userAdmin->roles()->syncWithoutDetaching([$adminRole->id]);
        $userGerente->roles()->syncWithoutDetaching([$gerenteRole->id]);

        // Permissions
        $permissionAdmin = Permission::firstOrCreate(['name' => 'admin'], ['description' => 'Access to admin dashboard']);
        $permissionManageUsers = Permission::firstOrCreate(['name' => 'manage_users'], ['description' => 'Manage users']);
        $listUser = Permission::firstOrCreate(['name' => 'list-user'], ['description' => 'Listar registros']);
        $createUser = Permission::firstOrCreate(['name' => 'create-user'], ['description' => 'Criar registro']);
        $editUser = Permission::firstOrCreate(['name' => 'edit-user'], ['description' => 'Editar registro']);
        $showUser = Permission::firstOrCreate(['name' => 'show-user'], ['description' => 'Visualizar registro']);
        $deleteUser = Permission::firstOrCreate(['name' => 'delete-user'], ['description' => 'Deletar registro']);
        $acessoACL = Permission::firstOrCreate(['name' => 'acl'], ['description' => 'Acesso ao ACL']);

        // Role com Permission
        $adminRole->permissions()->syncWithoutDetaching([
            $permissionAdmin->id,
            $permissionManageUsers->id,
            $acessoACL->id,
        ]);

        $gerenteRole->permissions()->syncWithoutDetaching([
            $listUser->id,
            $createUser->id,
        ]);
    }
}