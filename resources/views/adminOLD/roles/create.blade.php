@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
        </div>
        {{-- <form action="{{ route($routeName.'.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="name" aria-describedby="nameHelp">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" aria-describedby="emailHelp">
                </div>

            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Enviar</button>
            </div>
        </form> --}}

        <x-alert :message='session("msg")' :status='session("status")' />

        <x-form :action="route($routeName . '.store')" method="post">
            @include('admin.roles.form')
            
            <div class="card-footer">
                <button type="submit" class="btn btn-primary float-end">Adicionar</button>
            </div>
        </x-form>
    </div>
</div>

@endsection