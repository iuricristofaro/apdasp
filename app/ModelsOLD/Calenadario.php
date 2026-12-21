<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calenadario extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url',
        'cover'
    ];
    
}
