@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Teste - 2
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('home.index') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="{{ route('teste2.index') }}">Teste - 2</a></li>
            <li class="active">Ver Todos de Teste - 2</li>
        </ol>
    </section>
        <section class="content">
        <div class="row">
            @if ($errors->any())
                <div class="alert alert-success hide-msg icon-asterisk message-red" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                    <ul class="errors">
                        @foreach ($errors->all() as $error)
                            <li class="error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(Session()->exists('message') )
                <div class="alert alert-success hide-msg icon-asterisk message-green" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                    {!! Session::get('message') !!}
                </div>
            @endif

            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                    <h3 class="box-title">Dados Cadastrais</h3>
                    </div>
                    <form action="{{ route('teste2.salvar') }}" method="post" class="app_form" enctype="multipart/form-data">
                    @csrf

                    <div class="nav_tabs_content">

                        <div class="label_g2">
                            

                            <label class="label">
                                <span class="legend">Foto</span>
                                <input type="file" class="form-control" multiple name="imagens[]" required>
                            </label>
                        </div>
                        
                    </div>

                    <div class="text-right mt-2">
                        <button class="btn btn-large btn-green icon-check-square-o">Criar Imóvel</button>
                    </div>
                </form>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

