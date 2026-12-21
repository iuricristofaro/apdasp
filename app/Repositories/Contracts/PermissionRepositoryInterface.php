<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PermissionRepositoryInterface
{
    public function all(string $column = 'id', string $order = 'DESC'): Collection;
    public function orderBy($column, $direction = 'desc');
    public function paginate($perPage = 10, $columns = ['*'], $pageName = 'page', $page = null, string $column = 'id', string $order = 'DESC') : LengthAwarePaginator;
    public function findWhereLike(array $columns, string $search, string $column = 'id', string $order = 'DESC'):Collection;
    public function create(array $data): bool;
    public function find($id);
    public function update($id, array $data): bool;
    public function delete($id): bool;
    public function scopeQuery(\Closure $scope);
    public function where($column, $operator = null, $value = null, $boolean = 'and');
    
}
