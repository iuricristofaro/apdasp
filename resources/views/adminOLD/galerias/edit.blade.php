@extends('admin.layouts.app')

@section('content')
    <section class="dash_content_app">

        <header class="dash_content_app_header">
            <h2 class="icon-user-plus">Editar Galeria das Fotos</h2>

            <div class="dash_content_app_header_actions">
                <nav class="dash_content_app_breadcrumb">
                    <ul>
                        <li><a href="{{ route('home.index') }}">Dashboard</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('fotos.index') }}">Galeria das Fotos</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('fotos.edit', $foto->id) }}" class="text-orange">Editar Galeria das Fotos</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <div class="dash_content_app_box">
            <div class="nav">

                @if( isset($errors) && count($errors) > 0 )
                    <div class="alert alert-danger message-red" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                        @foreach( $errors->all() as $error )
                        <p>{{$error}}</p>
                        @endforeach
                    </div>
                @endif

                

                @if(Session()->exists('message') )
                    <div class="alert alert-success hide-msg icon-asterisk message-green" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                        {!! Session::get('message') !!}
                    </div>
                @endif

                <ul class="nav_tabs">
                    <li class="nav_tabs_item">
                        <a href="#data" class="nav_tabs_item_link active">Dados Cadastrais</a>
                    </li>
                </ul>

                <form class="app_form" action="{{ route('fotos.update', $foto->id) }}" method="post" enctype="multipart/form-data"> 
                    @csrf
                    @method('PUT')

                    <div class="nav_tabs_content">
                    <div id="data">
                        
                        <label class="label">
                            <span class="legend">*Titulo:</span>
                            <input type="text" name="title" placeholder="Titulo" value="{{ old('title') ?? $foto->title}}"/>
                        </label>

                        <label class="label">
                            <span class="legend">Descrição:</span>
                            <textarea name="description" cols="30" rows="10" class="mce">{{ old('description') ?? $foto->description }}</textarea>
                        </label>

                        <label class="label">
                            <span class="legend">*Texto:</span>
                            <input type="text" name="url" placeholder="Url" value="{{ old('url') ?? $foto->url }}"/>
                        </label>

                        
                        <div class="label_g2">
                            

                            <label class="label">
                                <span class="legend">Foto</span>
                                <input type="file" name="cover">
                            </label>
                        </div>
                    </div>


                </div>

                    <div class="text-right mt-2">
                        <button class="btn btn-large btn-green icon-check-square-o" type="submit">Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

