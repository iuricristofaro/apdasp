<?php

namespace App\Repositories\Eloquent;
    
use App\Repositories\Contracts\SliderRepositoryInterface;  // correto
use App\Repositories\Eloquent\AbstractRepository;
use App\Models\Slider;
use Illuminate\Support\Facades\Hash;

class SliderRepository extends AbstractRepository implements SliderRepositoryInterface
{
    protected $model = Slider::class;
}