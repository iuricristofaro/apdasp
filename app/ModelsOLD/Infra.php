<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infra extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'description',
        'cover',
        'url',
    ];

}
