@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Blog</h3>
              <div class="box-tools">
                <a href="{{ route('blog.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
                <div class="col-md-3 col-sm-4"><i class="fa fa-fw fa-plus"></i></div>
            </a>
              </div>
            </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                            <th>#</th>
                            <th>Titulo</th>
                            <th>Descrição</th>
                            <th>Url</th>
                            <th>Data</th>
                            <th>Imagem</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($blogs as $blog)
                            <tr>
                                <td>
                                    {{ $blog->id }}
                                </td>
                                <td>
                                    {{ $blog->title }}
                                </td>
                                <td>
                                    {!!  html_entity_decode(Str::substr($blog->description, 3, 18)) !!}
                                    
                                </td>
                            
                                <td>
                                    {{ $blog->url }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($blog->created_at)) }}
                                </td>

                                <td>
                                    <img src="{{ url("storage/{$blog->cover}") }}" style="width:50px; height:50px;" alt="">
                                </td>
                                <td>
                                    <a href="{{ route('blog.show', $blog->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('blog.edit', $blog->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $blogs->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection