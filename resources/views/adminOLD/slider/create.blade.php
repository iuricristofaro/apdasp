@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
        </div>

        <x-alert :message='session("msg")' :status='session("status")' />

        <x-form :action="route($routeName . '.store')" method="post" enctype="multipart/form-data">
            @include('admin.slider.form')
            <div class="card-footer">
                <button type="submit" class="btn btn-primary float-end">Adicionar</button>
            </div>
        </x-form>
    </div>
</div>

@endsection



@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    tinymce.init({
        selector: '.slider_description',
        height: 400,
        menubar: false,
        skin: 'oxide',
        content_css: 'default',
        plugins: 'link lists code table',
        toolbar: 'undo redo | blocks | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'link table | removeformat | code | help',

        content_style: 'body { background-color: #FFF; color: #000; }'
    });
});
</script>
@endpush