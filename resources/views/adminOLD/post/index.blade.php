@extends('admin.layouts.app')

@section('content')

<section class="dash_content_app">

    <header class="dash_content_app_header">
        <h2 class="icon-search">Filtro</h2>

        <div class="dash_content_app_header_actions">
            <nav class="dash_content_app_breadcrumb">
                <ul>
                    <li><a href="{{ route('admin.home.index') }}">Dashboard</a></li>
                    <li class="separator icon-angle-right icon-notext"></li>
                    <li><a href="{{route('admin.posts.index')}}">Posts</a></li>
                    <li class="separator icon-angle-right icon-notext"></li>
                    <li><a href="" class="text-orange">Filtro</a></li>
                </ul>
            </nav>

            <a href="{{route('admin.posts.create')}}" class="btn btn-orange icon-building-o ml-1">Criar</a>
            <button class="btn btn-green icon-search icon-notext ml-1 search_open"></button>
        </div>
    </header>

    

    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <table id="dataTable" class="nowrap hover stripe" width="100" style="width: 100% !important;">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Titulo</th>
                    <th>SubTitulo</th>
                    <th>Descrição</th>
                    <th>Ação</th>
                </tr>
                </thead>
                <tbody>
                @foreach($posts as $post)
                    <tr>
                        {{-- <td><a href="" class="text-orange">UpInside Treinamentos LTDA</a></td> --}}
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->subtitle }}</td>
                        {{-- <td>{{ $post->description }}</td> --}}
                        <td>{{ $post->content }}</td>
                        <td>
                            
                            <form action="{{ route('admin.posts.destroy', $post->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-green icon-pencil-square-o">Editar</a> |
                                <button type="submit" class="btn btn-danger icon-trash-o">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection