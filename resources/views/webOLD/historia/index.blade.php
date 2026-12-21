@extends('web.layouts.app')

@section('content')

<section id="id">
    <div class="container my-5">
        <div class="row">
            @foreach($data as $historia)
            <div class="col-md-6 col-sm-12">
                <h2>{{$historia->title}}</h2>
                <p>
                    {!!  html_entity_decode(Str::substr($historia->description, 3)) !!}
                </p>
            </div>
            <div class="col-md-5 col-sm-12">
                <img src="{{ url("storage/{$historia->cover}") }}" alt="" class="img-fluid">
            </div>
            @endforeach
        </div>
    </div>
</section>
    <section id="team">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="intro">
                        <!-- <h6>Team</h6> -->
                        <h1>Equipe</h1>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach($teans as $team)
                <div class="col-lg-4 col-md-8">
                    <div class="team-member">
                        <div class="image">
                            <img src="{{ url("storage/{$team->cover}") }}"  alt="">
                            <div class="social-icons">
                                <a href="{{$team->fb}}"><i class='bx bxl-facebook'></i></a>
                                <a href="{{$team->instagram}}"><i class='bx bxl-instagram'></i></a>
                                <a href="{{$team->youtube}}"><i class='bx bxl-youtube'></i></a>
                            </div>
                            <div class="overlay"></div>
                        </div>

                        <h5>{{ $team->name }}</h5>
                        <p>{{$team->carga}}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection