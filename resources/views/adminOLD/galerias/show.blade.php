@extends('admin.layouts.app')

@section('content')
<section class="dash_content_app">
    <header class="dash_content_app_header">
            <h2 class="icon-search">Filtro</h2>

            <div class="dash_content_app_header_actions">
                <nav class="dash_content_app_breadcrumb">
                    <ul>
                        <li><a href="{{ route('home.index') }}">Dashboard</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('fotos.index') }}">Galeria das Fotos</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('fotos.show', $evento->id )}}" class="text-orange">Show Galeria das Fotos</a></li>
                    </ul>
                </nav>
            </div>
    </header>


    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <ul>
                <li>Nome: {{ $galeria->title }}</li>
                <li>Url: {{ $galeria->url }}</li> <br>

                <li>Imagem: <img src="{{ url("storage/{$galeria->cover}") }}" style="width:50px; height:50px;" alt=""></li><br>

                <li>Data: {{ date('d/m/Y', strtotime($galeria->created_at)) }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection