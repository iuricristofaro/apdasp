@extends('web.layouts.app')

@section('content')

<section id="id">
    <div class="container my-5">
        @foreach($data as $atividades)
            <div class="row border rounded-1 my-5">
            
                <div class="col-md-5 col-sm-12">
                    <img src="{{ url("storage/{$atividades->cover}") }}" alt="" class="img-fluid">
                </div>
                <div class="col-md-6 col-sm-12">
                    <h2 class="my-3">{{$atividades->title}}</h2>
                    
                    <br>
                    <p>
                        {!!  html_entity_decode(Str::substr($atividades->description, 3, 400)) !!}
                    </p>
                <div class="col float-start p-3">
                    <span>{{ date('d/m/Y', strtotime($atividades->created_at)) }}</span>
                </div>
                <div class="col float-end">
                    <a href="{{ route('atividades', $atividades->url) }}" class="btn btn-lg btn-success my-2">Ver mais</a>
                    </div>
                </div>
            </div>
         @endforeach
    </div>
</section>




@endsection