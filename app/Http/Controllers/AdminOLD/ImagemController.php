<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Imagem;
use Intervention\Image\ImageManagerStatic as Image;
use Validator;

class ImagemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $registros = Imagem::where('deletado','=','N')->orderBy('id','DESC')->paginate(5);
        

        return view('admin.imagem.index', compact('registros'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.imagem.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->hasFile('imagens')){
        
        $imagens = $request->imagens;

        $imagemRegras = array(
          'imagem' => 'required|image',
        );

        foreach($imagens as $imagem){
          $imagemArray = array('imagem' => $imagem);
          $imageValidator = Validator::make($imagemArray, $imagemRegras);
          if ($imageValidator->fails()) {
            return redirect()->route('imagens.create')
                        ->withErrors($imageValidator)
                        ->withInput();
          }
        }

            // $cover = $request->imagens;
            foreach ($imagens as $imagem) {
                $imagem_nome = time().$imagem->getClientOriginalName();
                $imagem->move("imagens/",$imagem_nome);

                

                $auxNome = explode(".", $imagem->getClientOriginalName());

                $image1 = Image::make("imagens/".$imagem_nome)->fit(312,206)->save("imagens/pequena-".$imagem_nome);
                $image2 = Image::make("imagens/".$imagem_nome)->fit(500,300)->save("imagens/galeria-".$imagem_nome);
                $image3 = Image::make("imagens/".$imagem_nome)->fit(1200,600)->save("imagens/slide-".$imagem_nome);

                $auxNome = explode(".",$imagem->getClientOriginalName());
                $imagemModel = Imagem::create(["titulo"=>$auxNome[0],"descricao"=>""]);
                $imagemModel->arquivos()->create(["url"=>"imagens/pequena-".$imagem_nome,"tamanho"=>"P"]);
                $imagemModel->arquivos()->create(["url"=>"imagens/galeria-".$imagem_nome,"tamanho"=>"G"]);
                $imagemModel->arquivos()->create(["url"=>"imagens/slide-".$imagem_nome,"tamanho"=>"S"]);
            }
        }

        return redirect()->route('imagens.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $registro = Imagem::find($id);

        return view('admin.imagem.edit',compact('registro'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
            $this->validate($request, [
            'titulo' => 'required',
            ]);
            $registro = Imagem::find($id);
            $registro->update($request->all());

            if($request->hasFile('imagem')){
            $this->validate($request, [
                    'imagem' => 'required|image',
            ]);

            $imagem = $request->file('imagem');

            $imagem_nome = time().$imagem->getClientOriginalName();
            $imagem->move("imagens/",$imagem_nome);

            $image1 = Image::make("imagens/".$imagem_nome)->fit(312,206)->save("imagens/pequena-".$imagem_nome);
            $image2 = Image::make("imagens/".$imagem_nome)->fit(500,300)->save("imagens/galeria-".$imagem_nome);
            $image3 = Image::make("imagens/".$imagem_nome)->fit(1200,600)->save("imagens/slide-".$imagem_nome);

            $auxNome = explode(".",$imagem->getClientOriginalName());

            $imagPequena = $registro->arquivos()->where('tamanho','=','P')->first();
            $imagGaleria = $registro->arquivos()->where('tamanho','=','G')->first();
            $imagSlide = $registro->arquivos()->where('tamanho','=','S')->first();

            $imagPequena->update(["url"=>"imagens/pequena-".$imagem_nome]);
            $imagGaleria->update(["url"=>"imagens/galeria-".$imagem_nome]);
            $imagSlide->update(["url"=>"imagens/slide-".$imagem_nome]);

        }

        return redirect()->route('imagens.edit',$id);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Imagem::find($id)->update(['deletado'=>'S']);

        return redirect()->route('imagens.index');
    }

    public function excluidas()
    {

      $registros = Imagem::where('deletado','=','S')->orderBy('id','DESC')->paginate(5);

      return view('admin.imagem.excluidas',compact('registros'));
    }

    public function recupera($id)
    {

        Imagem::find($id)->update(['deletado'=>'N']);

        return redirect()->route('imagens.excluidas');

    }

}
