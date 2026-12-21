<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Facades\Validator;

class TesteImagemController extends Controller
{
    public function index()
    {
        return view('admin.teste.index');
    }

    public function create()
    {
        return view('admin.teste.create');
    }

    public function teste1Post(Request $request)
    {

        $this->validate($request,[
            "cover"=>"required|image"
        ],[
            "cover.required"=>"Preencha uma imagem"
        ]);

        if($request->hasFile('cover')){
            // $cover = $request->file('cover');
            $cover = $request->cover;
            $imagem_nome = time().$cover->getClientOriginalName();

            $cover->move("imagem/",$imagem_nome);
            
            // $cover = Image::make("imagem/".$imagem_nome)->resize(300, 200)->save("imagem/300_200_".$imagem_nome);
                $cover = Image::make("imagem/".$imagem_nome)->fit(1200,600)->brightness(-20)->save("imagem/slide3_".$imagem_nome);
                $cover = Image::make("imagem/".$imagem_nome)->fit(400,400)->save("imagem/pequena_".$imagem_nome);
                $cover = Image::make("imagem/".$imagem_nome)->fit(600,400)->save("imagem/galeria_".$imagem_nome);
                
            dd("feito");
        }

        return view('admin.teste.create');
    }

    public function teste2()
    {
        return view('admin.teste2.index');
    }

    public function create2()
    {
        return view('admin.teste2.create');
    }

    public function teste2Post(Request $request)
    {


        if($request->hasFile('imagens')){
        
            $imagens = $request->imagens;

            $imagemRegras = array(
            'imagem' => 'required|imagens',
        );

        foreach($imagens as $imagem){
          $imagemArray = array('imagem' => $imagem);
          $imageValidator = Validated::make($imagemArray, $imagemRegras);
          if ($imageValidator->fails()) {
            return redirect()->route('teste2.create')
                        ->withErrors($imageValidator)
                        ->withInput();
          }
        }

            // $imagens = $request->imagens;
            foreach ($imagens as $imagem) {
                $imagem_nome = time().$imagem->getClientOriginalName();
                $imagem->move("multiplas2/",$imagem_nome);
            }
        }

        return "ok";
    }
}
