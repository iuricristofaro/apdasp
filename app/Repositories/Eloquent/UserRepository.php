<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRepository extends AbstractRepository implements UserRepositoryInterface
{
    protected $model = User::class;

    public function create(array $data): bool
    {
        $roles = Arr::get($data, 'roles', []);
        $data  = Arr::except($data, ['roles']);

        $data['password'] = Hash::make($data['password']);

        return DB::transaction(function () use ($data, $roles) {
            $model = $this->model->create($data);
            $model->roles()->sync($roles);

            return (bool) $model;
        });
    }

    public function update($id, array $data): bool
    {
        $model = $this->model::find($id);

        if (! $model) {
            return false;
        }

        $roles = Arr::get($data, 'roles', []);
        $data  = Arr::except($data, ['roles']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return DB::transaction(function () use ($model, $data, $roles) {
            $model->roles()->sync($roles);

            return (bool) $model->update($data);
        });
    }
}