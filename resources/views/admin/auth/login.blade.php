@extends('admin.layouts.login')

@section('content')
    <div class="login-box">
        <div class="login-logo">
            <a href="../index2.html"><b>Admin</b>LTE</a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
            <p class="login-box-msg">Faça login para iniciar sua sessão</p>

            <form action="{{ route('login.process') }}" method="post">
                @csrf
                @method('POST')

                <div class="input-group mb-3">
                <input type="email" name="email" id="email" placeholder="Digite o e-mail de usuário" class="form-control" value="{{ old('email') }}" required>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>
                <div class="input-group mb-3">
                <input type="password" name="password" id="password" placeholder="Digite a senha de usuário" class="form-control" value="{{ old('password') }}" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-8">
                        <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                        <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
                        </div>
                    </div>
                    <!-- /.col -->
                    <div class="col-4">
                            <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Sign In</button>
                            </div>
                    </div>
                </div>
            </form>

            <p class="mb-1">
                <a href="forgot-password.html">I forgot my password</a>
            </p>
            <p class="mb-0">
                <a href="register.html" class="text-center"> Register a new membership </a>
            </p>
            </div>
        </div>
    </div>
@endsection