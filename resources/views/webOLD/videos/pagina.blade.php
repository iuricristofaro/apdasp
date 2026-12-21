@extends('web.layouts.app')

@section('content')

<div class="container my-5">
    @if(!!$videosForSales)
        @foreach($videosForSales as $videos)
            <div class="row">
                
                <div class="px-4 py-5 my-5 text-center">
                <iframe width="650" height="400" src="https://www.youtube.com/embed/{{$videos->video}}"></iframe>
                   

                     <div class="col">
                        <span>{{ date('d/m/Y', strtotime($videos->created_at)) }}</span>
                    </div>
                    <h1 class="display-5 fw-bold text-body-emphasis p-1">{{$videos->title}}</h1> 
                    <div class="col-lg-6 mx-auto"> 
                        <p>{!!  html_entity_decode(Str::substr($videos->description, 3)) !!}</p> 
                        </div> 
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

@endsection