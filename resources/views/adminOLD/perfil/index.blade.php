@extends('admin.layouts.app')

@section('content')

    {{-- <div class="col-md-12">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#meupessoas" data-toggle="tab" aria-expanded="true">Minha Pessoas</a></li>
              <li class=""><a href="#senha" data-toggle="tab" aria-expanded="false">Minha Senha</a></li>
              <li class=""><a href="#avatar" data-toggle="tab" aria-expanded="false">Alterar Avatar</a></li>
            </ul>
            <div class="tab-content">
                @if( Session::has('success') )
                    <div class="callout callout-success hide-msg" style="float: left; width: 100%; margin: 10px 0px;">
                        {{Session::get('success')}}
                    </div>
                @endif
                <div class="tab-pane active" id="meupessoas">
                    
                    {!!  Form::model(auth()->user(), ['route' => 'users.update']) !!}
                        <div class="form-group">
                            {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nome Completo']) !!}
                        </div>
                        <div class="form-group">
                            {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'E-Mail', 'disabled' => 'disabled']) !!}
                        </div>
                        <div class="form-group">
                            {!! Form::text('celular', null, ['class' => 'form-control', 'placeholder' => 'Whatsapp']) !!}
                        </div>
                        <div class="form-group">
                            {!! Form::text('cpf', null, ['class' => 'form-control', 'placeholder' => 'CPF']) !!}
                        </div>
                        <div class="btn-group">
                            {!! Form::submit("Salvar", ['class' => 'btn btn-success']) !!}
                        </div>
                    
                    {!! Form::close() !!}
                    
                </div>
                <div class="tab-pane" id="senha">
                	@if( Session::has('success') )
		                <div class="callout callout-success hide-msg" style="float: left; width: 100%; margin: 10px 0px;">
		                    {!! Session::get('success') !!}
		                </div>
		            @endif
                   {!! Form::open(['route' => 'update.password']) !!}

                    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                        
                        <input id="password" type="password" class="form-control" placeholder="Senha" name="password" required>

                        @if ($errors->has('password'))
                        <span class="help-block">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                        @endif
                    </div>

                    <div class="form-group">

                        <input id="password-confirm" type="password" class="form-control" placeholder="Confirmar Senha" name="password_confirmation" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success">
                            Atualizar Senha
                        </button>
                    </div>
                    {!! Form::close() !!}
                    
                </div>


            </div>
        </div>
    </div> --}}


<section class="content">
    <div class="row">
        <div class="col-md-3">
            
            <div class="box box-primary">
                <div class="box-body box-profile">
                    {{-- <img class="profile-user-img img-responsive img-circle" src="../../dist/img/user4-128x128.jpg" alt="User profile picture"> --}}
                    @if( auth()->user()->image != '' && file_exists(public_path('storage/'.auth()->user()->image)) )
                        <img src="{{url('storage/'.auth()->user()->image)}}" alt="" class="profile-user-img img-responsive img-circle">
                    @else
                        <img src="{{asset('assets/admin/imgens/no-image.png')}}" alt="" class="profile-user-img img-responsive img-circle">
                    @endif

                    {{-- @if( auth()->user()->image != '' && file_exists(public_path('uploads/users/'.auth()->user()->image)) )
                        <img src="{{url('uploads/users/'.auth()->user()->image)}}" alt="" class="user-image img-bordered-sm">
                    @else
                        <img src="{{url('assets/images/no-image.png')}}" alt="" class="user-image img-bordered-sm">
                    @endif --}}
                    <h3 class="profile-username text-center">{{auth()->user()->name}}</h3>

                    {{-- <p class="text-muted text-center">Software Engineer</p> --}}

                    {{-- <ul class="list-group list-group-unbordered">
                        <li class="list-group-item">
                        <b>Followers</b> <a class="pull-right">1,322</a>
                        </li>
                        <li class="list-group-item">
                        <b>Following</b> <a class="pull-right">543</a>
                        </li>
                        <li class="list-group-item">
                        <b>Friends</b> <a class="pull-right">13,287</a>
                        </li>
                    </ul>

                    <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a> --}}
                    </div>
                    
            </div>
               
        </div>
                <!-- /.col -->
        <div class="col-md-9">
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#meusdados" data-toggle="tab">Meus Dados</a></li>
              <li><a href="#senha" data-toggle="tab">Alterar Senha</a></li>
              <li><a href="#fotos" data-toggle="tab">Fotos</a></li>
            </ul>
            <div class="tab-content">
                @if( Session::has('success') )
                    <div class="callout callout-success hide-msg" style="float: left; width: 100%; margin: 10px 0px;">
                        {{Session::get('success')}}
                    </div>
                @endif
                <div class="active tab-pane" id="meusdados">
                    <form class="form-horizontal" action="{{ route('perfil.update',  Auth::id()) }}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="name" class="col-sm-2 control-label">Nome Completo</label>
                            <div class="col-sm-10">
                                <!-- Added name="name" attribute below -->
                                <input type="text" class="form-control" id="name" name="name" placeholder="Nome Completo" value="{{ old('name') ?? auth()->user()->name }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="col-sm-2 control-label">Email</label>
                            <div class="col-sm-10">
                                <!-- Disabled inputs are NOT sent to the server. Keep this in mind for your Controller validation. -->
                                <input type="email" class="form-control" id="email" placeholder="Email" value="{{ old('email') ?? auth()->user()->email }}" disabled>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cpf" class="col-sm-2 control-label">CPF</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control mask-doc" id="cpf" name="cpf" placeholder="CPF" value="{{ old('cpf') ?? auth()->user()->cpf }}">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="col-sm-offset-2 col-sm-10">
                                <button type="submit" class="btn btn-danger">Salvar</button>
                            </div>
                        </div>
                    </form>

                </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="senha">
                <form class="form-horizontal" action="{{ route('senha.update', Auth::id())}}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="" class="col-sm-2 control-label">Senha</label>

                        <div class="col-sm-10">
                            <input type="password" class="form-control" id="senha" name="password" placeholder="Senha" value="{{ $user->password ?? old('password') }}">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-danger">Salvar</button>
                        </div>
                    </div>
                </form>
              </div>
              <!-- /.tab-pane -->

            <div class="tab-pane" id="fotos">
                <br>
                <form class="form-horizontal" action="{{ route('file.update') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    
                    <div class="form-group">
                        <label for="inputEmail" class="col-sm-2 control-label">Fotos</label>

                        <div class="col-sm-10">
                            <input type="file" id="image" name="image">
                        </div>
                    </div>
                    
                    
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-danger">Salvar</button>
                        </div>
                    </div>
                </form>
            </div>
              <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
          </div>
          <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
    </div>
</section>
        
@endsection



@push('js')
    {{-- <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('assets/admin/js/jquery.mask.min.js') }}"></script> --}}
    <script src="{{ asset('assets/admin/js/jquery.mask.js') }}"></script>
    <!-- JS Mask -->
<script>
var cellMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
    cellOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(cellMaskBehavior.apply({}, arguments), options);
        }
    };

    $('.mask-cell').mask(cellMaskBehavior, cellOptions);
    $('.mask-phone').mask('(00) 0000-0000');
    $(".mask-date").mask('00/00/0000');
    $(".mask-datetime").mask('00/00/0000 00:00');
    $(".mask-month").mask('00/0000', {reverse: true});
    $('.mask-rg').mask('99.999.999-9', {reverse: true});
    $(".mask-doc").mask('000.000.000-00', {reverse: true});
    $(".mask-cnpj").mask('00.000.000/0000-00', {reverse: true});
    $(".mask-zipcode").mask('00000-000', {reverse: true});
    $(".mask-money").mask('R$ 000.000.000.000.000,00', {reverse: true, placeholder: "R$ 0,00"});
</script>
@endpush