<div class="card-body">
    <table class="table table-bordered" role="table">
        <thead>
        <tr>
            @foreach ($columnList as $key => $value)
                <th scope="col">{{ $value }}</th>
            @endforeach
            <th scope="col">Ações</th>
        </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $list)
                <tr class="align-middle">
                    @foreach ($columnList as $colKey => $colValue)
                        <td>
                            @if ($colKey === 'content')
                                {{ Str::limit(strip_tags($list->$colKey), 100) }}
                            @elseif ($colKey === 'image')
                                <img src="{{ $list->image_url }}" width="60">
                            @else
                                {{ $list->$colKey }}
                            @endif
                        </td>
                    @endforeach
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route($routeName.'.show', $list->id) }}"><i class="bi bi-search"></i></a>
                        <a class="btn btn-sm btn-primary" href="{{ route($routeName.'.edit', $list->id) }}"><i class="bi bi-pencil-square"></i></a>
                        <a class="btn btn-sm btn-danger" href="{{ route($routeName.'.destroy', [$list->id, 'delete=true']) }}"><i class="bi bi-trash3"></i></a>
                    </td>
                </tr>
                
            @endforeach
        </tbody>
    </table>
</div>