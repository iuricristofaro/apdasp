<section class="content-header">
    <h1>Dashboard</h1>
    <ol class="breadcrumb">
        @if(isset($caminhos))
            @foreach ($caminhos as $caminho)
                @if($caminho['url'])
                    <li><a href="{{ $caminho['url'] }}"><i class="fa fa-dashboard"></i>{{ $caminho['titulo'] }}</a></li>
                    {{-- <li class="active">Dashboard</li> --}}
                @else
                    <li><i class="fa fa-dashboard"></i>Dashboard</li>
                @endif
            @endforeach
        @endif
    </ol>
</section>