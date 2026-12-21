@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
                
            </div>

            @include('admin.posts.comments.comment')
           {{-- <x-alert :message='session("msg")' :status='session("status")' /> --}}

            {{-- <div class="card-body">
                <p>Nome: {{ $data->title }}</p>
                <p>Descrição: {!! $data->content !!}</p>
                <p>Data de Criação: {{ date('d/m/Y', strtotime($data->created_at)) }}</p>
            </div>

            @if ($delete)
                <x-form :action="route($routeName . '.destroy', $data->id)" method="DELETE">
                    @csrf
                    <div class="card-footer">
                        <button type="submit" class="btn btn-danger float-end">Excluir</button>
                    </div>
                </x-form>
            @endif --}}
            
        <!-- /.card -->
    </div>
</div>
@endsection