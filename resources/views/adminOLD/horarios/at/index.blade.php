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
                        <li><a href="{{ route('at.index') }}" class="text-orange">Administração Atual - At</a></li>
                    </ul>
                </nav>

                <a href="{{ route('at.create') }}" class="btn btn-orange icon-user ml-1">Criar Administração Atual - At</a>
            </div>
    </header>


    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <table id="dataTable" class="nowrap stripe" width="100" style="width: 100% !important;">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Titulo</th>
                    <th>Texto</th>
                    <th>Descrição</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($ats as $at)
                    <tr>
                        <td>{{ $at->id }}</td>
                        <td>{{ $at->title }}</td>
                        <td>{{ $at->text }}</td>
                        <td>{!!  html_entity_decode(substr($at->description, 500)) !!}</td>
                        <td>{{ date('d/m/Y', strtotime($at->created_at)) }}</td>
                        <td>
                            <a href="{{ route('at.show', $at->id)}}" class="icon-binoculars"></a> |
                            <a href="{{ route('at.edit', $at->id)}}" class="icon-clipboard"></a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection