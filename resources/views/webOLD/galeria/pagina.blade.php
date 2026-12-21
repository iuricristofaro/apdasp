@extends('web.layouts.app')

@section('css')
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/css/lightbox.min.css">
@endsection

@section('content')



    <div class="photo-gallery">
        <div class="container">
            <br><br>
            <div class="intro">
                <h2 class="text-center">Galeria de Fotos</h2>
            </div>
            {{-- <div class="row photos">
                @if($imovel->galeria()->count())
                    @foreach($galeria as $car)
                        <div class="col-sm-6 col-md-4 col-lg-3 item">
                            <a href="{{ asset($car->imagem) }}" data-lightbox="photos">
                                <img src="{{ asset($car->imagem) }}" alt="" class="img-fluid">
                            </a>
                            
                        </div>
                    
                    @endforeach
                    @else

                    <img src="{{asset($imovel->imagem)}}" class="responsive-img"/>
                @endif
            </div> --}}




            <div class="row text-center text-lg-start">
                @if($imovel->galeria()->count())
                    @foreach($galeria as $car)
                        <div class="col-lg-3 col-md-4 col-6">
                            <a href="{{ asset($car->imagem) }}" class="d-block mb-4 h-100" data-lightbox="photos">
                                <img class="img-fluid img-thumbnail photos" src="{{ asset($car->imagem) }}" alt="">
                            </a>
                        </div>
                    @endforeach
                @else

                    <img src="{{asset($imovel->imagem)}}" class="responsive-img"/>
                @endif
            </div>


        </div>
    </div>
    <br><br>
@endsection

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/js/lightbox.min.js"></script>
<script>

</script>

@endsection