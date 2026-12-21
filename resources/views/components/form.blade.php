@php
    $method = strtolower($method);
    $formMethod = in_array($method, ['get', 'post']) ? $method : 'post';
@endphp

<form action="{{ $action }}" method="{{ $formMethod }}" enctype="multipart/form-data">
    @csrf

    @if(in_array($method, ['put', 'patch', 'delete']))
        @method($method)
    @endif

    {{ $slot ?? '' }}
</form>