<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CommentRepositoryInterface
{
    public function all(string $column = 'id', string $order = 'DESC'): Collection;
    public function find($id);
    public function create(array $data);   // <- sem ": bool"
    public function update($id, array $data): bool;
    public function delete($id): bool;
    
}
