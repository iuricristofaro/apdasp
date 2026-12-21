<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\App;
use App\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if(!App::runningInConsole()){
          foreach ($this->listPermissions() as $key => $permission) {
            Gate::define($permission->name, function ($user) use($permission) {
                return $user->hasRoles($permission->roles) || $user->isAdmin();
            });
          }
        }

        
        
        Gate::before(function ($user, $ability) {
            if ($user->isAdmin()) {
                return true;
            }
        });

        Gate::define('is-admin', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('manage_users', function ($user) {
            return $user->hasPermission('manage_users') || $user->isAdmin();
        });

        Gate::define('acl', function ($user) {
            return $user->hasRoleAcl();
        });

    }

    private function listPermissions()
    {
      return Permission::with('roles')->get();
    }
}
