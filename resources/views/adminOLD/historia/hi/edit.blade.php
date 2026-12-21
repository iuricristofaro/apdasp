@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Editar</h3>
                </div>
                @if ($errors->any())
                    <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                        <ul class="errors">
                            @foreach ($errors->all() as $error)
                                <li class="error">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session()->exists('message') )
                    <div class="btn btn-block btn-success hide-msg" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                        {!! Session::get('message') !!}
                    </div>
                @endif
                <br>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="app_form" action="{{ route('historia.hi.update', $team->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Titulo</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Nome Completo" value="{{ old('name') ?? $team->name}}">
                        </div>
                        <div class="form-group">
                            <label for="">Facebook</label>
                            <input type="text" class="form-control" id="fb" name="fb" placeholder="Facebook" value="{{ old('fb') ?? $team->fb }}"/>
                        </div>
						<div class="form-group">
                            <label for="">Instagram</label>
                            <input type="text" class="form-control" id="instagram" name="instagram" placeholder="Instagram" value="{{ old('instagram') ?? $team->instagram }}"/>
                        </div>
						<div class="form-group">
                            <label for="">Youtube</label>
                            <input type="text" class="form-control" id="youtube" name="youtube" placeholder="Youtube" value="{{ old('youtube') ?? $team->youtube }}"/>
                        </div>
						<div class="form-group">
                            <label for="">Carga</label>
                            <input type="text" class="form-control" id="carga" name="carga" placeholder="Carga" value="{{ old('carga') ?? $team->carga }}"/>
                        </div>
                
                        <div class="form-group">
                            <label for="exampleInputFile">Fotos - Perfil</label>
                            <input type="file" name="cover">
                        </div>
                    </div>
                    <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Enivar</button>
                </div>
                </form>
          </div>
        </div>
    </div>
</section>

@endsection

