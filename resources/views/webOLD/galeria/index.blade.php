@extends('web.layouts.app')

@section('content')


<section class="pt-5 pb-5 shadow-sm">
  <div class="container">
    <div class="row pt-5">
      <div class="col-12">
        <h3 class="intro">Galeria de Fotos</h3>
      </div>
    </div>
    <div class="row">
        @foreach($carro as $car)
        <div class="col-lg-4 mb-3 d-flex align-items-stretch">
            <div class="card">
            <img src="{{ url($car->imagem) }}" class="card-img-top" alt="Card Image">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $car->titulo }}</h5>
                    
                    <a href="{{ route('galeria-de-fotos', Str::slug($car->id)) }}" class="btn btn-primary text-white mt-auto align-self-start">Book now</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
  </div>
</section>
@endsection


