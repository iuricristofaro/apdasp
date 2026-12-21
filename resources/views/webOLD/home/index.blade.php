@extends('web.layouts.app')

@section('content')


    {{-- <div id="loop-slider" data-autoplay="true" data-speed="8000">
		@if($slider->count())
		
			<ul id="img-group">
				@foreach($slider as $sli)
				<li class="slide" data-img="{{ url("storage/{$sli->cover}") }}" alt="">
					<h1>{{ $sli->title }}</h1>
				</li>
				@endforeach
			</ul>
	  	
		@endif
    </div> --}}



<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-interval="3000">
  
  <div class="carousel-inner">
	@foreach($slider as $key => $sli)
		<div class="carousel-item {{ $key == 0 ? 'active': '' }}">
			@if ($sli->cover)
				<img src="{{ url("storage/{$sli->cover}") }}" class="d-block w-100" alt="...">
			@endif
			<div class="carousel-caption d-none d-md-block">
				<h5 class="h5-bg">{{ $sli->title }}</h5>
				<p class="p-bg">{!!  html_entity_decode(Str::substr($sli->description, 3)) !!}</p>
                <a href="{{ route('slider', $sli->url) }}" class="btn btn-lg btn-success my-2">Ver mais...</a>
			</div>
            
		</div>
    @endforeach
  </div>
  
</div>

    <section id="blog">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="intro">
                        <h1>Blog</h1>
                    </div>
                </div>
            </div>
            @foreach ($blogs as $blog )
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card product-card">
                    <img src="{{ url("storage/{$blog->cover}") }}" class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title product-title">{{ $blog->title }}</h5>
                        <p class="card-text">{!!  html_entity_decode(Str::substr($blog->description, 3, 120)) !!}</p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>


<section id="services" class="text-center">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="intro">
                    <h1>Serviços</h1>
                    {{-- <p class="mx-auto">Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                        roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old</p> --}}
                </div>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($services as $service )
                <div class="col-lg-4 col-md-6">
                    <div class="service">
                        <img src="{{ url("storage/{$service->cover}") }}" alt="">
                        <h5>{{ $service->title }}</h5>
                        <p>{!!  html_entity_decode(Str::substr($service->description, 3)) !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

        

        

    <section class="bg-light" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="intro">
                        <h1>Parceiras</h1>
                        {{-- <p class="mx-auto">Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                            roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old</p> --}}
                    </div>
                </div>
            </div>
        </div>
        {{-- <div id="projects-slider" class="owl-theme owl-carousel">
            <div class="project">
                <div class="overlay"></div>
                <img src="{{ asset('assets/web/img/project1.jpg') }}" alt="">
                <div class="content">
                    <h2>Consulting Marketing</h2>
                    <h6>Website Design</h6>
                </div>
            </div>
            <div class="project">
                <div class="overlay"></div>
                <img src="{{ asset('assets/web/img/project2.jpg') }}" alt="">
                <div class="content">
                    <h2>Consulting Marketing</h2>
                    <h6>Website Design</h6>
                </div>
            </div>
            <div class="project">
                <div class="overlay"></div>
                <img src="{{ asset('assets/web/img/project3.jpg') }}" alt="">
                <div class="content">
                    <h2>Consulting Marketing</h2>
                    <h6>Website Design</h6>
                </div>
            </div>
            <div class="project">
                <div class="overlay"></div>
                <img src="{{ asset('assets/web/img/project4.jpg') }}" alt="">
                <div class="content">
                    <h2>Consulting Marketing</h2>
                    <h6>Website Design</h6>
                </div>
            </div>
            <div class="project">
                <div class="overlay"></div>
                <img src="{{ asset('assets/web/img/project5.jpg') }}" alt="">
                <div class="content">
                    <h2>Consulting Marketing</h2>
                    <h6>Website Design</h6>
                </div>
            </div>
        </div> --}}
        <div class="owlslider owl-carousel owl-theme">
            @foreach ($parceiras as $parceira )
                <div class="item">
                    <img src="{{ url("storage/{$parceira->cover}") }}" alt="">
                <div class="content">
                    <h2>{{ $parceira->title }}</h2>
                </div>
            </div>
            @endforeach
        </div>
    </section>

@endsection

{{-- @section('js')

<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha384-tsQFqpEReu7ZLhBV2VZlAu7zcOV+rXbYlF2cqB8txI/8aZajjp4Bqd+V6D5IgvKT" crossorigin="anonymous"></script>
  <script src="{{ asset('assets/web/js/loopslider.min.js') }}"></script>
<script>

@endsection --}}