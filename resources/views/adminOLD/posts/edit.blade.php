@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
        </div>
        

        <x-alert :message='session("msg")' :status='session("status")' />

        <x-form :action="route($routeName . '.update', $data->id)" method="PUT">
            @include('admin.posts.form')
            <div class="card-footer">
                <button type="submit" class="btn btn-primary float-end">Atualizar</button>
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
        selector: '#content',
        height: 400,
        menubar: false,
        skin: 'oxide',
        content_css: 'default',
        plugins: 'link image lists code table',
        toolbar: 'undo redo | blocks | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'link image table | removeformat | code | help',

        images_upload_handler: function (blobInfo, progress) {
            return new Promise(function (resolve, reject) {
                const formData = new FormData();
                formData.append('image', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', document.querySelector('input[name="_token"]').value);

                fetch("{{ route('admin.posts.uploadImage') }}", {
                    method: 'POST',
                    body: formData,
                })
                .then(response => response.json())
                .then(data => {
                    if (data.url) {
                        resolve(data.url);
                    } else {
                        reject('Erro ao enviar imagem.');
                    }
                })
                .catch(() => {
                    reject('Erro ao enviar imagem.');
                });
            });
        },

        content_style: 'body { background-color: #FFF; color: #000; }'
    });
});
</script>
@endpush