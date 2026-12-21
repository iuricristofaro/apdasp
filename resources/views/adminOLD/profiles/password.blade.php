@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        <div class="col-md-12">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="account" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
                        </div>
                        <x-alert :message='session("msg")' :status='session("status")' />
                        <div class="card-body">
                            <form class="row g-3" action="{{ route('admin.profiles.password.update', Auth::user()->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="col-md-6">
                                    <label class="form-label" for="settings-name">Senha Atual:</label>
                                        <input type="password" class="form-control" id="current_password" name="current_password">
                                    @error('current_password')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="settings-email">Nova Senha:</label>
                                     <input type="password" class="form-control" id="password" name="password">
                                    @error('password')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="password_confirmation">Confirmar Nova Senha:</label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

