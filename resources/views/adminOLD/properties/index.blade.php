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
                    <li><a href="{{ route('properties.index') }}">Galeria das Fotos</a></li>
                </ul>
            </nav>

            <a href="{{ route('properties.create') }}" class="btn btn-orange icon-home ml-1">Criar Galeria das Fotos</a>
            
        </div>
    </header>


    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <div class="realty_list">
                @if(!empty($properties))
                    @foreach($properties as $property)
                        <div class="realty_list_item mb-2">
                            <div class="realty_list_item_actions_stats">
                                <img src="{{ $property->cover() }}" alt="">
                                <ul>
                                    <li>{{ $property->title }}</li>
                                </ul>
                            </div>

                            <div class="realty_list_item_actions">
                                <ul>
                                    <li class="icon-eye">1234 Visualizações</li>
                                </ul>
                                <div>
                                    <a href="" class="btn btn-blue icon-eye">Visualizar Imóvel</a>
                                    <a href="{{ route('properties.edit', ['property' => $property->id]) }}" class="btn btn-green icon-pencil-square-o">Editar
                                        Galeria das Fotos</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="no-content">Não foram encontrados registros!</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection