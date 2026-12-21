<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebTesteController extends Controller
{
    public function index()
    {
        return view('web.teste.index');
    }
}
