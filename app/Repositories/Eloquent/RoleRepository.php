<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\Role;

class RoleRepository extends AbstractRepository implements RoleRepositoryInterface
{

    protected $model = Role::class;

    public function create(array $data): bool
    {
        $model = $this->model->create($data);
        if(isset($data['permissions']) && count($data['permissions'])){
          foreach ($data['permissions'] as $key => $value) {
             $model->permissions()->attach($value);
          }
        }
        return (bool) $model;
    }

    public function update($id, array $data): bool
    {
        $model = $this->find($id);
        if($model){

          $permissions = $model->permissions;
          if(count($permissions)){
            foreach ($permissions as $key => $value) {
               $model->permissions()->detach($value->id);
            }
          }

          if(isset($data['permissions']) && count($data['permissions'])){
            foreach ($data['permissions'] as $key => $value) {
               $model->permissions()->attach($value);
            }
          }
          return (bool) $model->update($data);
        }else{
          return false;
        }
    }

}