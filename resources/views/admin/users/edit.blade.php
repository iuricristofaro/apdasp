@extends('admin.layouts.app')

@section('content')
@include('admin.layouts._caminho')
<div class="w-full h-screen overflow-x-hidden border-t flex flex-col">
    <main class="w-full flex-grow p-6">
        <h1 class="w-full text-3xl text-black pb-6">Editar</h1>

        <div class="flex flex-wrap">
             @if ($errors->any())
                <div class="font-regular relative block w-full rounded-lg bg-green-500 p-4 text-base leading-5 text-white opacity-100" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                    <ul class="errors">
                        @foreach ($errors->all() as $error)
                            <li class="error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(Session()->exists('message') )
                <div class="font-regular relative block w-full rounded-lg bg-green-500 p-4 text-base leading-5 text-white opacity-100" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                    {!! Session::get('message') !!}
                </div>
            @endif
            <div class="w-full lg:w-2/2 my-6 pr-0 lg:pr-2">
                <p class="text-xl pb-6 flex items-center">
                    <i class="fa fa-edit mr-3"></i> Editar
                </p>
                <div class="leading-loose">
                    <form class="p-10 bg-white rounded shadow-xl" action="{{ route('users.update', $user->id) }}" method="post" enctype="multipart/form-data">  
                        @csrf
                        @method('PUT')

                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">Nome Completo</label>
                            <input type="text" class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" id="name" name="name" required="" placeholder="Nome Completo" value="{{ old('name') ?? $user->name }}">
                        </div>
                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">CPF</label>
                            <input class="w-full px-5 py-4 text-gray-700 bg-gray-200 rounded" id="document" name="document" type="text" required="" placeholder="CPF" value="{{ old('document') ?? $user->document }}">
                        </div>
                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">E-Mail</label>
                            <input class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" id="email" name="email" type="email" required="" placeholder="E-mail" value="{{ old('email') ?? $user->email }}">
                        </div>
                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="">Fotos</label>
                            <input type="file" name="cover">
                        </div>
                        <div class="mt-6">
                            <button class="px-4 py-1 text-white font-light tracking-wider bg-gray-900 rounded" type="submit">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

