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
                        <li><a href="{{ route('at.index') }}">Administração Atual - At</a></li>
                        <li class="separator icon-angle-right icon-notext"></li>
                        <li><a href="{{ route('at.show', $at->id )}}" class="text-orange">Show Administração Atual - At</a></li>
                    </ul>
                </nav>
            </div>
    </header>


    <div class="dash_content_app_box">
        <div class="dash_content_app_box_stage">
            <ul>
                <li>Nome: {{ $at->title }}</li>

                <li>Email: {{ $at->text }}</li> <br>

                <li>Descrição: {!!  html_entity_decode(Str::substr($at->description, 5)) !!}</li><br>

                <li>Data: {{ date('d/m/Y', strtotime($at->created_at)) }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection