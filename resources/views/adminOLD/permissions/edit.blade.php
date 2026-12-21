@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
        </div>

        <x-alert :message='session("msg")' :status='session("status")' />

        <x-form :action="route($routeName . '.update', $data->id)" method="PUT">
            @include('admin.permissions.form')
            <div class="card-footer">
                <button type="submit" class="btn btn-primary float-end">Atualizar</button>
            </div>
        </x-form>
    </div>
</div>

@endsection