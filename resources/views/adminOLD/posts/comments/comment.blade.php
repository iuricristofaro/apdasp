@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $data->title }}</h3>
        </div>

        <x-alert :message='session("msg")' :status='session("status")' />

        <div class="card-body">
            {!! $data->content !!}
        </div>

        @if ($delete)
            <x-form :action="route($routeName . '.destroy', $data->id)" method="DELETE">
                <div class="card-footer">
                    <button type="submit" class="btn btn-danger float-end">Excluir Post</button>
                </div>
            </x-form>
        @endif
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Comentários ({{ $data->comments->count() }})</h5>
        </div>
        <div class="card-body">
            <x-form :action="route('admin.comments.store')" method="post">
                <input type="hidden" name="post_id" value="{{ $data->id }}">
                <div class="mb-3">
                    <label for="title" class="form-label">Titulo</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Titulo" value="{{ old('title') }}">
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="3" placeholder="Escreva um comentário...">{{ old('content') }}</textarea>
                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Comentar</button>
            </x-form>

            <hr>

            @forelse ($data->comments as $comment)
                <div class="border-bottom py-2">
                    <strong>{{ $comment->user->name }}</strong>
                    <h5>{{ $comment->title }}</h5>
                    <p class="mb-1">{{ $comment->content }}</p>
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                </div>
            @empty
                <p class="text-muted">Nenhum comentário ainda.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection