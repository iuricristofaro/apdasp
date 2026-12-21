@extends('admin.layouts.app')

@section('content')

<section class="dash_content_app">

    <header class="dash_content_app_header">
        <h2 class="icon-user-plus">Editar Posts</h2>

        <div class="dash_content_app_header_actions">
            <nav class="dash_content_app_breadcrumb">
                <ul>
                    <li><a href="{{ route('admin.home.index') }}">Dashboard</a></li>
                    <li class="separator icon-angle-right icon-notext"></li>
                    <li><a href="{{route('admin.posts.index')}}">Posts</a></li>
                    <li class="separator icon-angle-right icon-notext"></li>
                    <li><a href="#">Editar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    @if($errors->all())
        @foreach($errors->all() as $error)
            @message(['color' => 'orange'])
            <p class="icon-asterisk">{{ $error }}</p>
            @endmessage
        @endforeach
    @endif

    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <form class="app_form" action="{{ route('admin.posts.update', $post->id) }}" method="post">
                @csrf
                @method('PUT')
                

                <label class="label">
                    <span class="legend">Titulo:</span>
                    <input type="text" name="title" placeholder="Titulo" value="{{ old('title') ?? $post->title }}"/>
                </label>

                <label class="label">
                    <span class="legend">SubTitulo:</span>
                    <input type="text" name="subtitle" placeholder="SubTitulo" value="{{ old('subtitle') ?? $post->subtitle }}"  />
                </label>

                <label class="label">
                    <span class="legend">Descrição:</span>
                    <textarea type="text" name="content" class="mce" placeholder="Descrição" style="height:150px">
                        {{ old('content') ?? $post->content }}
                    </textarea>
                </label>


                <div class="text-right">
                    <button class="btn btn-large btn-green icon-check-square-o" type="submit">Criar</button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection