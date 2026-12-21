<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Slider;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;
use Jeremykenedy\LaravelToast\Facades\Toast;
use Gate;

class HomeController extends Controller
{
    private $route = 'home';

    public function index(Request $request)
    {
       $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
        ];

        $sliderTotal = Slider::where('views', '>', 0)->get();
        
        $routeName = $this->route;

        // $list = $modelRepository->list();

        $UserTotal = User::count();

        try {
            // Dados estáticos para o gráfico dos usuários cadastrados
            // $userLabels = ['Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro', 'Janeiro', 'Fevereiro', 'Março', 'Abril'];
            // $userData = [100, 120, 110, 150, 140, 180, 120, 100, 110, 180, 190, 220];            

            // Define a data inicial como o primeiro dia do mês de 11 meses atrás
            $startDate = Carbon::now()->subMonths(11)->startOfMonth();

            // Define a data final como o último dia do mês atual
            $endDate = Carbon::now()->endOfMonth();

            // Seleciona a quantidade de usuários criados por mês nos últimos 12 meses
            // `DATE_FORMAT(created_at, '%Y-%m')` formata a data para "ano-mês"
            // `COUNT(*) as total` conta quantos usuários foram criados em cada mês
            $userByMonth = User::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
                // Filtra os usuários criados entre a data inicial e a data final
                ->whereBetween('created_at', [$startDate, $endDate])
                // Agrupa os resultados por mês
                ->groupBy('month')
                // Ordena os meses em ordem crescente
                ->orderBy('month')
                // Retorna os resultados no formato de coleção (chave = mês, valor = total)
                ->pluck('total', 'month');

            // Cria arrays vazios para armazenar os nomes dos meses (labels) e os totais (data)
            $userLabels = [];
            $userData = [];

            // Loop para gerar os 12 meses a partir da data inicial
            for ($i = 0; $i < 12; $i++) {
                // Clona a data inicial e adiciona $i meses para percorrer cada mês
                $month = $startDate->copy()->addMonth($i);

                // Formata o mês como "ano-mês" para usar como chave
                $key = $month->format('Y-m');

                // Adiciona o nome do mês (traduzido e com a primeira letra maiúscula) ao array de labels
                $userLabels[] = ucfirst($month->translatedFormat('F'));

                // Adiciona o total de usuários do mês (ou 0 se não houver registros) ao array de dados
                $userData[] = $userByMonth->get($key, 0);
            }
        } catch (Exception $e) {
            // Loga a exceção para análise posterior
            Log::error('Erro ao gerar dados do dashboard: ' . $e->getMessage());
            // Define valores padrão para os gráficos em caso de erro
            $userLabels = [];
            $userData = [];
        }

        return view('admin.'.$routeName.'.index', compact('caminhos','routeName', 'userLabels', 'userData', 'UserTotal', 'sliderTotal'));
    }


    
}
