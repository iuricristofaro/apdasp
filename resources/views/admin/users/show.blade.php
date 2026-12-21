@extends('admin.layouts.app')

@section('content')

@include('admin.layouts._caminho')

<div class="w-full h-screen overflow-x-hidden border-t flex flex-col">
    <main class="w-full flex-grow p-6">

        <div class="flex flex-wrap">
            <div class="relative flex flex-col mt-6 bg-white shadow-sm border border-slate-200 rounded-lg w-96">
                <div class="p-4">
                    <h5 class="mb-2 text-slate-800 text-xl font-semibold">
                        Listagem do usuário
                    </h5>
                    <p class="text-slate-600 leading-normal font-light">
                        {{ $user->name }}
                    </p>
                    <p class="text-slate-600 leading-normal font-light">
                        {{ $user->document }}
                    </p>
                    <p class="text-slate-600 leading-normal font-light">
                        {{ $user->email }}
                    </p>
                    <p class="text-slate-600 leading-normal font-light">
                        {{ date('d/m/Y', strtotime($user->created_at)) }}
                    </p>
                    <br>
                    <p class="text-slate-600 leading-normal font-light">
                        <img src="{{ url("storage/{$user->cover}") }}" style="width:50px; height:50px;" alt="">
                    </p>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="py-12">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="rounded-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4">Apagar</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>



@endsection