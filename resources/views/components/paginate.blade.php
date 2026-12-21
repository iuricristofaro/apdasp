<div class="card-footer clearfix">
    <br>
    @if (!$search && $data->count() > 0)
            {{ $data->links() }}
    @endif
    
</div>