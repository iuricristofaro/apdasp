@extends('admin.layouts.app')
@section('titulo', $secoes[$secao]['label'])
@section('migalhas')
  <li class="breadcrumb-item">Home</li>
  <li class="breadcrumb-item active" aria-current="page">{{ $secoes[$secao]['label'] }}</li>
@endsection

@section('content')
  <div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 pt-1 border-bottom-0">
      <ul class="nav nav-tabs">
        @foreach ($secoes as $chave => $info)
          <li class="nav-item">
            <a class="nav-link {{ $chave === $secao ? 'active' : '' }}" href="{{ route('admin.home.index', $chave) }}">
              {{ $info['label'] }}
              <span class="badge text-bg-secondary ms-1">{{ $totais[$chave] ?? 0 }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">{{ $secoes[$secao]['label'] }}</h5>
        <a class="btn btn-primary" href="{{ route('admin.home.create', $secao) }}"><i class="bi bi-plus-lg"></i> Novo item</a>
      </div>

      @if ($itens->isEmpty())
        <div class="text-center text-secondary py-5">
          <i class="bi bi-inbox fs-1 d-block"></i>
          Nenhum item cadastrado nesta seção.
        </div>
      @else
        <div class="table-responsive">
          @include('admin.home.' . $secao)
        </div>
      @endif
    </div>
  </div>
@endsection
