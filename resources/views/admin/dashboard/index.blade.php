@extends('admin.layouts.app')

@section('content')
    {{-- <section class="content">
		<div class="row">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box bg-aqua">
					<span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>
					<div class="info-box-content">
					<span class="info-box-text">Slider</span>
					
					@forelse ($sliderTotal as $slider)
						<div>
							{{ $slider->titulo }}: <span class="info-box-number">{{ $slider->views }}</span>
						</div>
					@empty
						<span class="text-muted">Nenhum slider cadastrado.</span>
					@endforelse
					</div>
				</div>
			</div>
			<div class="col-md-3 col-sm-6 col-xs-12">
			<div class="info-box bg-aqua">
				<span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

				<div class="info-box-content">
				<span class="info-box-text">Users</span>
				<span class="info-box-number">{{ $UserTotal }}</span>
				</div>
			</div>
			</div>
			<div class="col-md-3 col-sm-6 col-xs-12">
			<div class="info-box bg-aqua">
				<span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

				<div class="info-box-content">
				<span class="info-box-text">Permissao</span>
				<span class="info-box-number">0</span>
				</div>
			</div>
			</div>
			<div class="col-md-3 col-sm-6 col-xs-12">
			<div class="info-box bg-aqua">
				<span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

				<div class="info-box-content">
				<span class="info-box-text">Administrador</span>
				<span class="info-box-number">0</span>
				</div>
			</div>
			</div>
		</div>
		<div class="row">
			<div class="col-6 mb-4">
				<div class="card h-100">
					<div class="card-header">
						<h5 class="mb-0">Usuários Cadastrados (últimos 12 meses)</h5>
					</div>
					<div class="card-body">
						@if (count($userLabels) > 0)
							<canvas id="userChart" height="90"></canvas>
						@else
							<p class="text-muted mb-0">Não há dados suficientes para exibir o gráfico no momento.</p>
						@endif
					</div>
				</div>
			</div>
		</div>
    </section> --}}

    {{-- Visitas e acesso --}}
    <div class="row">
        <div class="col-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-primary"><i class="bi bi-eye"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Visitas hoje</span>
                    <span class="info-box-number">{{ number_format($visitasHoje, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-info"><i class="bi bi-graph-up"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Visitas (30 dias)</span>
                    <span class="info-box-number">{{ number_format($visitas30, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="info-box">
                <span class="info-box-icon text-bg-success"><i class="bi bi-person"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Usuários</span>
                    <span class="info-box-number">{{ $acesso['usuarios'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="info-box">
                <span class="info-box-icon text-bg-warning"><i class="bi bi-shield-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Perfis (roles)</span>
                    <span class="info-box-number">{{ $acesso['perfis'] ?? '—' }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="info-box">
                <span class="info-box-icon text-bg-danger"><i class="bi bi-key"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Permissões</span>
                    <span class="info-box-number">{{ $acesso['permissoes'] ?? '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Gráficos --}}
    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Visitas ao site, últimos 14 dias</h3></div>
                <div class="card-body">
                    @if ($temVisitas)
                        <canvas id="graficoVisitas" height="130" aria-label="Gráfico de visitas por dia" role="img"></canvas>
                    @else
                        <p class="text-muted mb-0">Rode <code>php artisan migrate</code> para ativar o contador de visitas.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Páginas mais vistas (30 dias)</h3></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse ($topPaginas as $p)
                                <tr><td>{{ $p->pagina }}</td><td class="text-end fw-semibold">{{ number_format($p->total, 0, ',', '.') }}</td></tr>
                            @empty
                                <tr><td class="text-muted p-3">Ainda sem visitas registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Pendências por módulo --}}
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Pendências e números por serviço</h3></div>
        <div class="card-body">
            @if (count($modulos))
                <div class="row">
                    <div class="col-lg-6">
                        <canvas id="graficoModulos" height="170" aria-label="Gráfico de pendências por serviço" role="img"></canvas>
                    </div>
                    <div class="col-lg-6">
                        <ul class="list-group list-group-flush">
                            @foreach ($modulos as $m)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi {{ $m['icone'] }} me-2"></i>
                                        @if ($m['url']) <a href="{{ $m['url'] }}">{{ $m['rotulo'] }}</a> @else {{ $m['rotulo'] }} @endif
                                    </span>
                                    <span class="badge text-bg-{{ $m['cor'] }}">{{ $m['total'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                <p class="text-muted mb-0">Nenhum módulo com tabela no banco ainda. Rode <code>php artisan migrate</code>.</p>
            @endif
        </div>
    </div>
        
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (typeof Chart === 'undefined') { return; }

        var visitas = document.getElementById('graficoVisitas');
        if (visitas) {
            new Chart(visitas, {
                type: 'line',
                data: {
                    labels: @json($serie['rotulos']),
                    datasets: [{ label: 'Visitas', data: @json($serie['valores']), borderColor: '#1557a8',
                                 backgroundColor: 'rgba(21,87,168,.15)', fill: true, tension: .3 }]
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
        }

        var modulos = document.getElementById('graficoModulos');
        if (modulos) {
            new Chart(modulos, {
                type: 'bar',
                data: {
                    labels: @json(array_column($modulos, 'rotulo')),
                    datasets: [{ label: 'Total', data: @json(array_column($modulos, 'total')), backgroundColor: '#e6c800' }]
                },
                options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
        }
    })();
</script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
    @if (count($userLabels) > 0)
    const ctx = document.getElementById('userChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($userLabels),
            datasets: [{
                label: 'Usuários cadastrados',
                data: @json($userData),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => `${context.parsed.y} usuário(s)`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
    @endif
</script> --}}
@endpush