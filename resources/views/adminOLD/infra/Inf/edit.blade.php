@extends('admin.layouts.app')

@section('content')


<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Editar</h3>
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
                <form class="app_form" action="{{ route('inf.update', $inf->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Titulo</label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Titulo" value="{{ old('title') ?? $inf->title}}">
                        </div>
                        <div class="form-group">
                            <label for="">Texto</label>
                            <input type="text" class="form-control" name="text" id="text" placeholder="Texto" value="{{ old('text') ?? $inf->text}}">
                        </div>
                        <div class="form-group">
                            <label for="">Url</label>
                            <input type="text" class="form-control" id="url" name="url" placeholder="URL" value="{{ old('url') ?? $inf->url }}">
                        </div>
                        <div class="form-group">
                            <label for="">Descrição</label>
                            <textarea id="description" name="description" class="mce form-control" rows="10" cols="80">{{ old('description') ?? $inf->description }}</textarea>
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
    height: 400,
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