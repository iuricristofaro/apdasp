<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inf extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text',
        'description',
        'url'
    ];
}
