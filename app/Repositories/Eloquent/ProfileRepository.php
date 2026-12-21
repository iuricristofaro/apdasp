<?php

namespace App\Repositories\Eloquent;
    
use App\Repositories\Contracts\ProfileRepositoryInterface;
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileRepository extends AbstractRepository implements ProfileRepositoryInterface
{
    protected $model = User::class;

    public function create(array $data): bool
    {
        $data['password'] = Hash::make($data['password']);
        $model = $this->model->create($data);
        if(isset($data['roles']) && count($data['roles'])){
          foreach ($data['roles'] as $key => $value) {
             $model->roles()->attach($value);
          }
        }
        return (bool) $model;
    }

    public function update($id, array $data): bool
    {
        $model = $this->model::find($id);

        if (!$model) {
            return false;
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        

        return $model->update($data);
    }

}