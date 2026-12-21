@if(session()->has('msg') && session()->has('status'))
    @php
        $msg = session('msg');
        $status = session('status');
        
        // Map status to the correct toast method
        $toastMethod = in_array($status, ['success', 'error', 'warning', 'info']) ? $status : 'info';
        Toast::{$toastMethod}($msg);
    @endphp

    {{-- <div class="alert alert-{{ $status }} alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <h5><i class="icon fa fa-check"></i> {{ $msg }}</h5>
    </div> --}}
    
@endif

@toasts