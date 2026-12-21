@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Todos de Usuários</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                        <th style="width: 10px">#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-Mail</th>
                        <th>Data</th>
                        </tr>
                        
                        @foreach($users as $user)
                        <tr>
                            <td>
                                {{ $user->id }}
                            </td>
                            <td>
                                {{ $user->name }}
                            </td>
                            <td>
                                {{ $user->cpf }}
                            </td>
                        
                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                {{ date('d/m/Y', strtotime($user->created_at)) }}
                            </td>

                            <td>
                                @if( auth()->user()->image != '' && file_exists(public_path('storage/'.auth()->user()->image)) )
                                    <img src="{{ Storage::url(auth()->user()->image) }}" alt="" class="profile-user-img img-responsive" style="width:50px">
                                @else
                                    <img src="{{asset('assets/admin/imgens/no-image.png')}}" alt="" class="profile-user-img img-responsive">
                                @endif
                            </td>
                            {{-- <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <a href="{{ route('roles.index', $user->id)}}" class="text-gray-500 hover:text-gray-100 mr-2">
                                    <i class="ri-slideshow-line"></i>
                                </a>
                                <a href="{{ route('users.edit', $user->id)}}" class="text-yellow-400 hover:text-gray-100 mx-2">
                                    <i class="ri-pencil-line"></i>
                                </a>
                            </td> --}}
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
              <ul class="pagination pagination-sm no-margin pull-right">
                {{-- <li><a href="#">«</a></li>
                <li><a href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">»</a></li> --}}
                {{ $users->links() }}
              </ul>
            </div>
          </div>
        </div>
    </div>
</section>

@endsection