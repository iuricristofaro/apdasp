@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
                @include('components.search', ['routeName' => $routeName, 'search' => $search, 'criar' => $criar ?? null])
                
            </div>

           <x-alert :message='session("msg")' :status='session("status")' />

            
            <!-- /.card-header -->
            @include('components.table', ['data' => $data, 'columnList' => $columnList, 'routeName' => $routeName])
            <!-- /.card-body -->
            @include('components.paginate', ['data' => $data, 'search' => $search])
        </div>
        <!-- /.card -->
    </div>
</div>
@endsection

@push('js')
    <script>

    </script>
@endpush