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
                </ul>
            </nav>

            <a href="{{ route('teste1.create') }}" class="btn btn-orange icon-home ml-1">Criar Galeria das Fotos</a>
            
        </div>
    </header>

    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <table id="dataTable" class="nowrap stripe" width="100" style="width: 100% !important;">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Titulo</th>
                    <th>Url</th>
                    <th>Imagem</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                {{-- @foreach($registros as $registro)
                    <tr>
                        <td>{{ $registro->id }}</td>
                        <td>{{ $registro->title }}</td>
                        <td>{{ $registro->url }}</td>
                        <td>
                            <img src="{{ url("storage/{$registro->cover}") }}" style="width:50px; height:50px;" alt="">
                        </td>
                        <td>{{ date('d/m/Y', strtotime($registro->created_at)) }}</td>
                        <td>
                            <a href="{{ route('galerias.index', $registro->id)}}"><i class="ri-file-image-line"></i></a> 
                        </td>
                    </tr>
                @endforeach --}}
                </tbody>
            </table>
        </div>
    </div>
    {{-- <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <div class="realty_list">
                @if(!empty($registros))
                    @foreach($registros as $registro)
                        <div class="realty_list_item mb-2">
                            <div class="realty_list_item_actions_stats">
                                <img src="{{ url("storage/{$registro->cover}") }}"  alt="">
                                <ul>
                                    <li>{{ $registro->title }}</li>
                                </ul>
                            </div>

                            <div class="realty_list_item_actions">
                                <ul>
                                    <li class="icon-eye">1234 Visualizações</li>
                                </ul>
                                <div>
                                    <a href="" class="btn btn-blue icon-eye">Visualizar Imóvel</a>
                                    <a href="{{ route('galerias.index',  $registro->id) }}" class="btn btn-green icon-pencil-square-o">Editar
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
    </div> --}}
</section>
@endsection