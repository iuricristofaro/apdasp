@extends('web.layouts.app')

@section('content')

<div class="container my-5">
    @if(!!$torcidaForSales)
        @foreach($torcidaForSales as $torcida)
            <div class="row">
                
                <div class="px-4 py-5 my-5 text-center">
                   
                    <img src="{{ url("storage/{$torcida->cover}") }}" alt="" class="img-fluid d-block mx-auto mb-4">
                     <div class="col">
                        <span>{{ date('d/m/Y', strtotime($torcida->created_at)) }}</span>
                    </div>
                    <h1 class="display-5 fw-bold text-body-emphasis p-1">{{$torcida->title}}</h1> 
                    <div class="col-lg-6 mx-auto"> 
                        <p>{!!  html_entity_decode(Str::substr($torcida->description, 3)) !!}</p> 
                        </div> 
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

@endsection