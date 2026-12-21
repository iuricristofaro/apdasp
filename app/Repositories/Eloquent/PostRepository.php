<?php

namespace App\Repositories\Eloquent;
    
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class PostRepository extends AbstractRepository implements PostRepositoryInterface
{
    protected $model = Post::class;

    public function create(array $data): bool
    {
        $model = $this->model->create($data);
        return (bool) $model;
    }

    public function update($id, array $data): bool
    {
        $model = $this->model::find($id);

        if (!$model) {
            return false;
        }

        return $model->update($data);
    }

}