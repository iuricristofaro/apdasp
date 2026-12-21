@extends('admin.layouts.app')

@section('content')
<!-- Main content -->
    <section class="content">
      
	  <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
          	<div class="info-box bg-aqua">
            	<span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>
				<div class="info-box-content">
				<span class="info-box-text">Slider</span>
				{{-- <span class="info-box-number">{{ $sliderTotal }}</span> --}}
				@forelse ($sliderTotal as $slider)
					<div>
						{{ $slider->titulo }}: <span class="info-box-number">{{ $slider->views }}</span>
					</div>
				@empty
					<span class="text-muted">Nenhum slider cadastrado.</span>
				@endforelse
				</div>
          	</div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box bg-aqua">
            <span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Users</span>
              <span class="info-box-number">{{ $UserTotal }}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box bg-aqua">
            <span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Permissao</span>
              <span class="info-box-number">0</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box bg-aqua">
            <span class="info-box-icon"><i class="fa fa-bookmark-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Administrador</span>
              <span class="info-box-number">0</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <!-- Main row -->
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
        
      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->


        
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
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
</script>
@endpush