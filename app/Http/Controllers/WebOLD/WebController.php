<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Slider as sliderModel;
use App\Models\Service;
use App\Models\blog;
use App\Models\Parceira;

class WebController extends Controller
{
    public function index()
    {
        $slider = Slider::all();
        $firstItemViews = $slider->first();
        if($firstItemViews){
            $firstItemViews->increment('views');
        //   $firstItemViews->views++;
        //   $firstItemViews->save(); 
        }
        
        $services = Service::all();

        $blogs = Blog::all();

        $parceiras = Parceira::all();

        return view('web.home.index', compact('slider', 'services', 'blogs', 'parceiras','firstItemViews'));
    }

    public function pagina($url)
    {
        $sliderForSales = sliderModel::get();
        $data = Slider::where('url', $url)->get()->first();

        return view('web.home.pagina', ['data' => $data, 'sliderForSales' => $sliderForSales]);
    }
}
