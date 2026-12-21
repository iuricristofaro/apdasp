@extends('admin.layouts.app')

@section('content')
    <section class="dash_content_app">

        <header class="dash_content_app_header">
            <h2 class="icon-search">Cadastrar Novo Galeria das Fotos</h2>

            <div class="dash_content_app_header_actions">
                <nav class="dash_content_app_breadcrumb">
                    <ul>
                        <li><a href="{{ route('home.index') }}">Dashboard</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('fotos.index') }}">Galeria das Fotos</a></li>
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

                <form action="{{ route('teste1.salvar') }}" method="post" class="app_form" enctype="multipart/form-data">
                    @csrf

                    <div class="nav_tabs_content">
                        <div id="data">
                            <label class="label">
                                <span class="legend">*Titulo:</span>
                                <input type="text" name="title" placeholder="Titulo" value="{{ old('title') }}"/>
                            </label>
                        </div>

                        <label class="label">
                            <span class="legend">Descrição:</span>
                            <textarea name="description" cols="30" rows="10" class="mce">{{ old('description')}}</textarea>
                        </label>

                         <label class="label">
                            <span class="legend">*Url:</span>
                            <input type="text" name="url" placeholder="Url" value="{{ old('url') }}"/>
                        </label>

                        
                        <div class="label_g2">
                            

                            <label class="label">
                                <span class="legend">Foto</span>
                                <input type="file" name="cover">
                            </label>
                        </div>
                        
                    </div>

                    <div class="text-right mt-2">
                        <button class="btn btn-large btn-green icon-check-square-o">Criar Imóvel</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        $(function () {
            $('input[name="files[]"]').change(function (files) {

                $('.content_image').text('');

                $.each(files.target.files, function (key, value) {
                    var reader = new FileReader();
                    reader.onload = function (value) {
                        $('.content_image').append(
                            '<div class="property_image_item">' +
                            '<div class="embed radius" ' +
                            'style="background-image: url(' + value.target.result + '); background-size: cover; background-position: center center;">' +
                            '</div>' +
                            '</div>');
                    };
                    reader.readAsDataURL(value);
                });
            });
        });
    </script>
@endsection