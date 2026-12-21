@extends('web.layouts.app')

@section('content')

<div class="container my-5">
    @if(!!$lazerForSales)
        @foreach($lazerForSales as $lazer)
            <div class="row">
                
                <div class="px-4 py-5 my-5 text-center">
                   
                    <img src="{{ url("storage/{$lazer->cover}") }}" alt="" class="img-fluid d-block mx-auto mb-4">
                     <div class="col">
                        <span>{{ date('d/m/Y', strtotime($lazer->created_at)) }}</span>
                    </div>
                    <h1 class="display-5 fw-bold text-body-emphasis p-1">{{$lazer->title}}</h1> 
                    <div class="col-lg-6 mx-auto"> 
                        <p>{!!  html_entity_decode(Str::substr($lazer->description, 3)) !!}</p> 
                        </div> 
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

@endsection