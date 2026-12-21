<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Historia;

class SobreController extends Controller
{
    public function index()
    {
        $teans = Team::all();
        $data = Historia::all();

        return view('web.historia.index', compact('teans', 'data'));
    }
}
