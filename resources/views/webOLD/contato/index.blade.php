@extends('web.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row gy-4">
        <div class="col-lg-4 col-sm-12 bg-cover"
            style="background-image: url({{ asset('assets/web/img/1/1.jpg') }}); min-height:300px;">
            <div>

            </div>
        </div>
        
        <div class="col-lg-8">
            <br><br>
            @if(Session::has('success'))

            <div class="alert alert-success hide-msg">

                {{Session::get('success')}}

            </div>

        @endif
            <form class="p-lg-5 col-12 row g-3" method="POST" action="{{ route('web.contato.store') }}">
                @csrf
                <div>
                    <h1>Entre em contato conosco!</h1>
                    <p>Dúvidas, sugestões, reclamações e outros assuntos</p>
                </div>
                <div class="col-lg-6">
                    <label for="" class="form-label">Nome Completo:</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nome Completo" value="{{ old('name') }}">
                </div>
                <div class="col-lg-6">
                    <label for="" class="form-label">Email</label>
                    <input type="text" name="email" id="email" class="form-control" placeholder="E-mail" value="{{ old('email') }}">
                    @if ($errors->has('email'))
                        <span class="text-danger">{{ $errors->first('email') }}</span>
                    @endif
                </div>
                <div class="col-12">
                    <label for="" class="form-label">Telefone ou Celular</label>
                    <input type="text" name="phone" class="form-control mask-phone" placeholder="Telefone ou Celular" value="{{ old('phone') }}">
                    @if ($errors->has('phone'))
                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                    @endif
                </div>
                <div class="col-12">
                    <label for="" class="form-label">Assunto</label>
                    <input type="text" name="subject" class="form-control"placeholder="Assunto" value="{{ old('subject') }}">
                    @if ($errors->has('subject'))
                        <span class="text-danger">{{ $errors->first('subject') }}</span>

                    @endif
                </div>
                <div class="col-12">
                    <label for="exampleInputEmail1" class="form-label">Messagem</label>
                    <textarea name="message" placeholder="Messagem"
                        class="form-control" id="" rows="4">{{ old('message') }}</textarea>
                        @if ($errors->has('message'))
                            <span class="text-danger">{{ $errors->first('message') }}</span>
                        @endif
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-brand">Enviar </button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection


@push('js')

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


    $(function(){
        setTimeout("$('.hide-msg').fadeOut();", 3000)
    });
</script>
@endpush