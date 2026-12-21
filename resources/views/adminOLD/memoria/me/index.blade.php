@extends('admin.layouts.app')

@section('content')
        <div class="w-full h-screen overflow-x-hidden border-t flex flex-col">
            <main class="w-full flex-grow p-6">
                <h1 class="text-3xl text-black pb-6">Todos de Memoria - Me</h1>

                <div class="w-full mt-12">
                    <h1 class="text-2xl font-semibold leading-tigh py-2">
                        Listagem dos Memoria - Me
                        <a href="{{ route('me.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm">+</a>
                    </h1>
                    <br>
                    <div class="bg-white overflow-auto">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        #
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Titulo
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Texto
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Url
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Data
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Ações
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($mes as $me)
                                <tr>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        {{ $me->id }}
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        {{ $me->title }}
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        {{ $me->text }}
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        {{ $me->url }}
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        {{ date('d/m/Y', strtotime($me->created_at)) }}
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-500 ">
                                        <a href="{{ route('me.show', $me->id)}}" class="text-gray-500 hover:text-gray-100 mr-2">
                                            <i class="ri-slideshow-line"></i>
                                        </a>
                                        <a href="{{ route('me.edit', $me->id)}}" class="text-yellow-400 hover:text-gray-100 mx-2">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        <div class="px-5 py-5 bg-white  flex flex-col xs:flex-row xs:justify-between">
                            {{ $mes->links() }}
                        </div>
                        
                    </div>
                </div>
            </main>
    
            
        </div>

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Memoria - Me</h3>
              <div class="box-tools">
                <a href="{{ route('me.create') }}" class="bg-blue-900 rounded-full text-white px-4 text-sm"> 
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
                            <th>Texto</th>
                            <th>Descrição</th>
                            <th>Url</th>
                            <th>Data</th>
                            <th>Ações</th>
                            </tr>
                            
                            @foreach($mes as $me)
                            <tr>
                                <td>
                                    {{ $me->id }}
                                </td>
                                <td>
                                    {{ $me->title }}
                                </td>
                                <td>
                                    {{ $me->text }}
                                </td>
                                <td>
                                    {!!  html_entity_decode(Str::substr($me->description, 3, 18)) !!}
                                    
                                </td>
                            
                                <td>
                                    {{ $me->url }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($me->created_at)) }}
                                </td>
                                
                                <td>
                                    <a href="{{ route('me.show', $me->id)}}">
                                        <i class="fa fa-fw fa-eye"></i>
                                    </a>
                                    |
                                    <a href="{{ route('me.edit', $me->id)}}">
                                        <i class="fa fa-fw fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                    <div class="pull-right">
                        {{ $memorias->links() }}
                    </div>
                </div>
        </div>
    </div>
    
</section>
@endsection