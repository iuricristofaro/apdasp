<?php

namespace App\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

abstract class AbstractRepository
{
    protected $model;

    public function __construct()
    {
        $this->model = $this->resolveModel();
    }

    public function all(string $column = 'id', string $order = 'DESC'): Collection
    {
        return $this->model->orderBy($column, $order)->get();
    }

    public function orderBy($column, $direction = 'desc')
    {
        return $this->model->orderBy($column, $direction);
    }

    public function paginate($perPage = 10, $columns = ['*'], $pageName = 'page', $page = null, string $column = 'id', string $order = 'DESC'): LengthAwarePaginator
    {
        return $this->model->orderBy($column, $order)->paginate($perPage, $columns, $pageName, $page);
    }

    public function findWhereLike(array $columns, string $search, string $column = 'id', string $order = 'DESC'): Collection
    {
        $query = $this->model;

        foreach ($columns as $value) {
            $query = $query->orWhere($value, 'like', '%'.$search.'%');
        }

        return $query->orderBy($column, $order)->get();
    }

    public function find($id, array $with = [])
    {
        return $this->model::with($with)->find($id);
    }

    public function scopeQuery(\Closure $scope)
    {
        $query = $this->model->newQuery();
        $query = $scope($query);
        return $query;
    }

    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        return $this->model->where($column, $operator, $value, $boolean);
    }

    public function create(array $data): bool
    {
        return (bool) $this->model::create($data);
    }

    public function createAndReturn(array $data)
    {
        return $this->model::create($data);
    }

    public function update($id, array $data): bool
    {
        $model = $this->model->find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete($id): bool
    {
        $model = $this->model->find($id);
        if ($model) {
            return $model->delete();
        }
        return false;
    }

    protected function resolveModel()
    {
        return app($this->model);
    }
}