@extends('admin.layouts.app')

@section('content')

<div className="w-1/2 text-left">
  <nav aria-label="breadcrumb" class="w-max">
    <ol class="flex w-full flex-wrap items-center rounded-md bg-blue-gray-50 bg-opacity-60 py-2 px-4">
      <li class="flex cursor-pointer items-center font-sans text-sm font-normal leading-normal text-blue-gray-900 antialiased transition-colors duration-300 hover:text-pink-500">
        <a class="opacity-60" href="#">
          <svg
            xmlns=""
            class="h-4 w-4"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
          </svg>
        </a>
        <span class="pointer-events-none mx-2 select-none font-sans text-sm font-normal leading-normal text-blue-gray-500 antialiased">
          /
        </span>
      </li>
      <li class="flex cursor-pointer items-center font-sans text-sm font-normal leading-normal text-blue-gray-900 antialiased transition-colors duration-300 hover:text-pink-500">
        <a class="opacity-60" href="#">
          <span>Components</span>
        </a>
        <span class="pointer-events-none mx-2 select-none font-sans text-sm font-normal leading-normal text-blue-gray-500 antialiased">
          /
        </span>
      </li>
      <li class="flex cursor-pointer items-center font-sans text-sm font-normal leading-normal text-blue-gray-900 antialiased transition-colors duration-300 hover:text-pink-500">
        <a
          class="font-medium text-blue-gray-900 transition-colors hover:text-pink-500"
          href="#"
        >
          Breadcrumbs
        </a>
      </li>
    </ol>
  </nav>
</div>
<div class="w-full h-screen overflow-x-hidden border-t flex flex-col">
    <main class="w-full flex-grow p-6">
        <h1 class="w-full text-3xl text-black pb-6">Novo</h1>

        <div class="flex flex-wrap">
             @if ($errors->any())
                <div class="font-regular relative block w-full rounded-lg bg-green-500 p-4 text-base leading-5 text-white opacity-100" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                    <ul class="errors">
                        @foreach ($errors->all() as $error)
                            <li class="error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(Session()->exists('message') )
                <div class="font-regular relative block w-full rounded-lg bg-green-500 p-4 text-base leading-5 text-white opacity-100" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                    {!! Session::get('message') !!}
                </div>
            @endif
            <div class="w-full lg:w-2/2 my-6 pr-0 lg:pr-2">
                <p class="text-xl pb-6 flex items-center">
                    <i class="fa fa-newspaper mr-3"></i> Criar
                </p>
                <div class="leading-loose">

                    <form class="app_form" action="{{ route('me.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">Titulo</label>
                            <input type="text" class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" name="title" placeholder="Titulo" value="{{ old('title') }}"/>
                        </div>

                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">Texto</label>
                            <input type="text" class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" name="text" placeholder="Texto" value="{{ old('text') }}"/>
                        </div>

                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">URL</label>
                            <input type="text" class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" name="url" placeholder="URL" value="{{ old('url') }}"/>
                        </div>

                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">Descrição</label>
                            <textarea name="description" cols="30" rows="10" class="mce">{{ old('description') }}</textarea>
                        </div>

                        <div class="mt-6">
                            <button class="px-4 py-1 text-white font-light tracking-wider bg-gray-900 rounded" type="submit">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>


<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Criar</h3>
                </div>
                @if ($errors->any())
                    <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                        <ul class="errors">
                            @foreach ($errors->all() as $error)
                                <li class="error">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session()->exists('message') )
                    <div class="btn btn-block btn-success hide-msg" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                        {!! Session::get('message') !!}
                    </div>
                @endif
                <br>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="app_form" action="{{ route('me.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Titulo</label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Titulo" value="{{ old('title') }}">
                        </div>
                        <div class="form-group">
                            <label for="">Url</label>
                            <input type="text" class="form-control" id="url" name="url" placeholder="URL" value="{{ old('url') }}">
                        </div>
                        <div class="form-group">
                            <label for="">Descrição</label>
                            <textarea id="description" name="description" class="mce form-control" rows="10" cols="80">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Enivar</button>
                </div>
                </form>
          </div>
        </div>
    </div>
</section>

@endsection
@push('js')
<script src="{{ asset('assets/admin/js/jquery.min.js')}}"></script>
<script src="{{ url(asset('assets/admin/js/tinymce/tinymce.min.js')) }}"></script>
<script>
// TINYMCE INIT

tinyMCE.init({
    selector: "textarea.mce",
    language: 'pt_BR',
    menubar: false,
    theme: "modern",
    height: 132,
    skin: 'light',
    entity_encoding: "raw",
    theme_advanced_resizing: true,
    plugins: [
        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
        "save table contextmenu directionality emoticons template paste textcolor media"
    ],
    toolbar: "styleselect | pastetext | removeformat |  bold | italic | underline | strikethrough | bullist | numlist | alignleft | aligncenter | alignright |  link | unlink | code | fullscreen",
    style_formats: [
        {title: 'Normal', block: 'p'},
        {title: 'Titulo 3', block: 'h3'},
        {title: 'Titulo 4', block: 'h4'},
        {title: 'Titulo 5', block: 'h5'},
        {title: 'Código', block: 'pre', classes: 'brush: php;'}
    ],
    link_class_list: [
        {title: 'Nenhum', value: ''},
        {title: 'Botão Verde', value: 'btn btn-green'},
        {title: 'Botão Azul', value: 'btn btn-blue'},
        {title: 'Botão Amarelo', value: 'btn btn-yellow'},
        {title: 'Botão Vermelho', value: 'btn btn-red'}
    ],
    setup: function (editor) {
        editor.addButton('laradevimage', {
            title: 'Enviar Imagem',
            icon: 'image',
            onclick: function () {
                $('.mce_upload').fadeIn(200, function (e) {
                    $("body").click(function (e) {
                        if ($(e.target).attr("class") === "mce_upload") {
                            $('.mce_upload').fadeOut(200);
                        }
                    });
                }).css("display", "flex");
            }
        });
    },
    link_title: false,
    target_list: false,
    theme_advanced_blockformats: "h1,h2,h3,h4,h5,p,pre",
    media_dimensions: false,
    media_poster: false,
    media_alt_source: false,
    media_embed: false,
    extended_valid_elements: "a[href|target=_blank|rel|class]",
    imagemanager_insert_template: '<img src="{$url}" title="{$title}" alt="{$title}" />',
    image_dimensions: false,
    relative_urls: false,
    remove_script_host: false,
    paste_as_text: true
});
</script>
@endpush