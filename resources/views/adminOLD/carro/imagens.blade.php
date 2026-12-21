@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Galeria das Fotos
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="{{ route('imagens.index') }}">Galeria das Fotos</a></li>
            <li class="active">Ver Todos de Galeria das Fotos</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="user-bottom">
                    <a href="{{ route('galeria.index', $carro) }}" class="btn btn-primary"><i class="fa fa-user-plus"></i> Voltar</a>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Galeria das Fotos</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">

  <?php $conta = 0; ?>
  @foreach($imagens as $imagem)
    <?php $imagem->selecionado = false; ?>
    @if($imagensCarro)
      @foreach($imagensCarro as $value)
        @if($value->imagem_id == $imagem->id)
          <?php $imagem->selecionado = true; ?>
        @endif
      @endforeach
    @endif

       <div class="col s12 m4">
         <div class="card">
           <div class="card-image">
             <img class="materialboxed" src="{{$imagem->pequenaUrl()}}">

           </div>
           <div class="card-content">
             <strong>{{$imagem->titulo}}</strong>
           </div>
           <div class="card-action" id="divID{{$imagem->id}}">
             @if($imagem->selecionado)
               <a onclick="removeImagem({{$imagem->id}},'divID{{$imagem->id}}')" class="btn btn-success">Remover imagem</a>
             @else
                <a onclick="selecionaImagem({{$imagem->id}},'divID{{$imagem->id}}')" class="btn btn-primary">Selecionar imagem</a>
             @endif

           </div>
         </div>
       </div>

       
<?php $conta++; ?>
       @if($conta == 3)
         <?php $conta=0; ?>
         </div>
         <div class="row">
       @endif
  @endforeach
  </div>
                    </div>

                    <div align="center" class="row fixed-top">
                        {{ $imagens->links() }}
                    </div>
                </div>
            </div>
        </div>


    </section>
@endsection

@section('js')

          <script type="text/javascript">

    function selecionaImagem(id,divID){
      $('#'+divID).html('<button class="btn orange">Processando..</button>');
      $.ajax({
          headers: {
              'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
          },
          type: 'POST',
          url: "{{route('galeria.store')}}",
          data: 'id='+id+'&carro={{$carro->id}}',
          success: function(data){
              console.log(data);
              $('#'+divID).html('<button onclick="removeImagem('+id+',\''+divID+'\')" class="btn btn-success">Remover imagem</button>');
          },
          error: function(){
              $('#'+divID).html('<a onclick="selecionaImagem('+id+',\''+divID+'\')" class="btn btn-primary">Selecionar imagem</a>');
          }
      });
    }
    function removeImagem(id,divID){
        $('#'+divID).html('<button class="btn orange">Processando..</button>');
        $.ajax({
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'DELETE',
            url: "{{route('galeria.remove')}}",
            data: 'id='+id+'&carro={{$carro->id}}',
            success: function(data){
                console.log(data);
                $('#'+divID).html('<a onclick="selecionaImagem('+id+',\''+divID+'\')" class="btn btn-primary">Selecionar imagem</a>');
            },
            error: function(){
                $('#'+divID).html('<button onclick="removeImagem('+id+',\''+divID+'\')" class="btn btn-success">Remover imagem</button>');
            }
        });
    }

  </script>

  @endsection