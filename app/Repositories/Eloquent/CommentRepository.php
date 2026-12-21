<?php

namespace App\Repositories\Eloquent;
    
use App\Repositories\Contracts\CommentRepositoryInterface;  // correto
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\Comment;
use Illuminate\Support\Facades\Hash;

class CommentRepository extends AbstractRepository implements CommentRepositoryInterface
{
    protected $model = Comment::class;
}