<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddACLSeeder extends Seeder
{
    public function run(): void
    {
        // Perfis
        $adminRole   = Role::firstOrCreate(['name' => 'admin'],   ['description' => 'Administrator role']);
        $gerenteRole = Role::firstOrCreate(['name' => 'gerente'], ['description' => 'Gerente role']);

        // Permissões
        $permissionAdmin       = Permission::firstOrCreate(['name' => 'admin'],        ['description' => 'Access to admin dashboard']);
        $permissionManageUsers = Permission::firstOrCreate(['name' => 'manage_users'], ['description' => 'Manage users']);
        $listUser              = Permission::firstOrCreate(['name' => 'list-user'],    ['description' => 'Listar registros']);
        $createUser            = Permission::firstOrCreate(['name' => 'create-user'],  ['description' => 'Criar registro']);
        $editUser              = Permission::firstOrCreate(['name' => 'edit-user'],    ['description' => 'Editar registro']);
        $showUser              = Permission::firstOrCreate(['name' => 'show-user'],    ['description' => 'Visualizar registro']);
        $deleteUser            = Permission::firstOrCreate(['name' => 'delete-user'],  ['description' => 'Deletar registro']);
        $acessoACL             = Permission::firstOrCreate(['name' => 'acl'],          ['description' => 'Acesso ao ACL']);

        // Perfil com permissões
        $adminRole->permissions()->syncWithoutDetaching([
            $permissionAdmin->id,
            $permissionManageUsers->id,
            $acessoACL->id,
        ]);

        $gerenteRole->permissions()->syncWithoutDetaching([
            $listUser->id,
            $createUser->id,
        ]);

        // Usuários: o e-mail do administrador vem do .env (ACL_ADMIN_EMAIL). O gerente é opcional.
        $emailAdmin   = env('ACL_ADMIN_EMAIL', 'iuricristofaro@gmail.com');
        $emailGerente = env('ACL_GERENTE_EMAIL');

        $userAdmin = User::where('email', $emailAdmin)->first();

        if ($userAdmin) {
            $userAdmin->roles()->syncWithoutDetaching([$adminRole->id]);
            $this->command->info("Perfil admin ligado a {$emailAdmin}.");
        } else {
            $this->command->warn("Usuário administrador ({$emailAdmin}) não encontrado: perfis e permissões foram criados, mas ninguém recebeu o perfil admin.");
        }

        if ($emailGerente && ($userGerente = User::where('email', $emailGerente)->first())) {
            $userGerente->roles()->syncWithoutDetaching([$gerenteRole->id]);
            $this->command->info("Perfil gerente ligado a {$emailGerente}.");
        }
    }
}