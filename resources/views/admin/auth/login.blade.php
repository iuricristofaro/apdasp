@extends('admin.layouts.login')

@section('content')
@php
    // Coloque o logotipo em public/img/logo-apdasp.png (PNG ou SVG, de preferência com fundo transparente).
    $temLogo = file_exists(public_path('assets/admin/imgens/apdasp.jpeg'));
@endphp

<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}" aria-label="APDASP, voltar ao site">
            @if ($temLogo)
                <img src="{{ asset('assets/admin/imgens/apdasp.jpeg') }}" alt="APDASP" style="max-width:100%; max-height:120px; height:auto;">
            @else
                APDASP
            @endif
        </a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Faça login para iniciar sua sessão</p>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="E-mail" value="{{ old('email') }}"
                           autocomplete="username" autofocus required>
                    <div class="input-group-text"><span class="bi bi-envelope" aria-hidden="true"></span></div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Senha" autocomplete="current-password" required>
                    <div class="input-group-text"><span class="bi bi-lock-fill" aria-hidden="true"></span></div>
                </div>

                <div class="row">
                    <div class="col-7">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                            <label class="form-check-label" for="remember">Lembrar de mim</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection