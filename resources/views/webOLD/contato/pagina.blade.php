@extends('web.layouts.app')

@section('content')

<div class="container my-5">
    @if(!!$virtualForSales)
        @foreach($virtualForSales as $virtual)
            <div class="row">
                
                <div class="px-4 py-5 my-5 text-center">
                   
                    <img src="{{ url("storage/{$virtual->cover}") }}" alt="" class="img-fluid d-block mx-auto mb-4">
                     <div class="col">
                        <span>{{ date('d/m/Y', strtotime($virtual->created_at)) }}</span>
                    </div>
                    <h1 class="display-5 fw-bold text-body-emphasis p-1">{{$virtual->title}}</h1> 
                    <div class="col-lg-6 mx-auto"> 
                        <p>{!!  html_entity_decode(Str::substr($virtual->description, 3)) !!}</p> 
                        </div> 
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

@endsection