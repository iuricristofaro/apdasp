<div class="d-flex justify-content-end gap-2 mb-3 d-print-none">
    <form action="{{ route($routeName.'.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control mr-2" placeholder="Pesquisar..." value="{{$search ?? ''}}">
        <button type="submit" class="btn btn-primary me-2">Pesquisar</button>
        <a href="{{ route($routeName.'.index') }}" class="btn btn-secondary">Limpar</a>
    </form>
    <a href="{{ route($routeName.'.create') }}" class="btn btn-primary float-right">{{$criar }}</a> 
</div>