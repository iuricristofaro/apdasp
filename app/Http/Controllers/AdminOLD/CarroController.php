<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Carro;
use App\Models\Imagem;
use App\Models\Galeria;

class CarroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $registros = Carro::orderBy("id","DESC")->paginate(10);

        return view('admin.carro.index',compact('registros'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

      return view('admin.carro.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'titulo' => 'required',
            'descricao' => 'required',
      ]);

      $carro = Carro::create($request->all());

      return redirect()->route('carros.index');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    public function indexGaleria(Carro $carro)
    {
      
      $registros = $carro->imagens()->where('deletado','=','N')->orderBy('ordem')->paginate(5);
      

      return view('admin.carro.galeria',compact('registros', 'carro'));
    }

    public function createGaleria(Carro $carro)
    {

      if($carro->imagens()->where('deletado','=','N')->count()){
        $imagensCarro = $carro->imagens()->where('deletado','=','N')->get();
      }else{
        $imagensCarro = null;
      }

      $imagens = Imagem::where('deletado','=','N')->orderBy('id','DESC')->paginate(6);

      return view('admin.carro.imagens', compact('imagens','carro','imagensCarro'));
    }

    public function storeGaleria(Request $request)
    {

      $dados = $request->all();

      $carro = Carro::find($dados['carro']);
      $imagem = Imagem::find($dados['id']);

      $ordem= 1;
      if($carro->imagens()->where('deletado','=','N')->count()){
        $aux = $carro->imagens()->where('deletado','=','N')->orderBy('ordem','DESC')->first();
        $ordem = $aux->ordem + 1;
      }

      if($carro->imagens()->where('imagem_id','=',$imagem->id)->count()){
        $aux = $carro->imagens()->where('imagem_id','=',$imagem->id)->first();
        $aux->update(['deletado'=>'N','ordem'=>$ordem]);
      }else{
        $carro->imagens()->create(['imagem_id'=>$imagem->id ,'url'=>$imagem->galeriaUrl(), 'ordem'=> $ordem]);
      }

      return $carro->imagens;
    }

    public function removeGaleria(Request $request)
    {
      $dados = $request->all();

      $carro = Carro::find($dados['carro']);
      $imagem = Imagem::find($dados['id']);

      if($carro->imagens()->where('imagem_id','=',$imagem->id)->count() > 1){
        $galerias = $carro->imagens()->where('imagem_id','=',$imagem->id)->get();
        foreach ($galerias as $galeria) {
          $galeria->update(['deletado'=>'S']);
        }
      }else{
        $galeria = $carro->imagens()->where('imagem_id','=',$imagem->id)->first();
        $galeria->update(['deletado'=>'S']);
      }

      return $carro->imagens;
    }

    public function editGaleria(Galeria $galeria)
    {
      
      $registro = $galeria;

      $carro = $galeria->carro;

      return view('admin.carro.editargaleria',compact('registro'));
    }

    public function updateGaleria(Request $request, Galeria $galeria)
    {
      
      $this->validate($request, [
            'ordem' => 'required|numeric',

      ]);

      $dados = $request->all();
      $registro = $galeria;
      $carro = $galeria->carro;

      $registro->update($request->all());


      return redirect()->route('galeria.index',$carro);

    }

    public function deleteGaleria(Request $request,Galeria $galeria)
    {

      $galeria->update(['deletado'=>'S']); 

      return redirect()->back();
    }
}
