@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        <div class="col-md-12">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="account" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
                        </div>
                        <x-alert :message='session("msg")' :status='session("status")' />
                        <div class="card-body">
                            <x-form class="row g-3" :action="route('admin.profiles.update', Auth::user()->id)" method="PUT">
                                @include('admin.profiles.form')
                            </x-form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/admin/js/jquery.js') }}"></script>
<script src="{{ asset('assets/admin/js/jquery.mask.js') }}"></script>
<script>
    var cellMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-00000' : '(00) 0000-00000';
    },
    cellOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(cellMaskBehavior.apply({}, arguments), options);
        }
    };

    $('.mask-cell').mask(cellMaskBehavior, cellOptions);
    $('.mask-phone').mask('(00) 0000-00000');
    $('.mask-doc').mask('000.000.000-00', {reverse: true});
    $('.mask-cep').mask('00000-000', {reverse: true});
    $('.mask-birth').mask('00/00/0000');

    document.getElementById('btn-search-cep').addEventListener('click', function () {
    const cep = document.getElementById('cep').value.replace(/\D/g, '');

        if (cep.length !== 8) {
            alert('Digite um CEP válido.');
            return;
        }

        fetch(`/admin/cep/${cep}`)
            .then(response => {
                if (!response.ok) throw new Error('CEP não encontrado');
                return response.json();
            })
            .then(data => {
                document.getElementById('street').value = data.logradouro || '';
                document.getElementById('neighborhood').value = data.bairro || '';
                document.getElementById('city').value = data.localidade || '';
                document.getElementById('state').value = data.uf || '';
            })
            .catch(() => {
                alert('CEP não encontrado.');
            });
    });
</script>
@endpush