<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        // ----- Visitas -----
        $temVisitas = Schema::hasTable('visitas_site');
        $dias = 14;
        $serie = ['rotulos' => [], 'valores' => []];
        $visitasHoje = $visitas30 = 0;
        $topPaginas = collect();

        if ($temVisitas) {
            $porDia = DB::table('visitas_site')
                ->where('data', '>=', now()->subDays($dias - 1)->toDateString())
                ->groupBy('data')->selectRaw('data, SUM(total) as total')
                ->pluck('total', 'data');

            for ($i = $dias - 1; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $serie['rotulos'][] = $d->format('d/m');
                $serie['valores'][] = (int) ($porDia[$d->toDateString()] ?? 0);
            }

            $visitasHoje = (int) DB::table('visitas_site')->where('data', now()->toDateString())->sum('total');
            $visitas30 = (int) DB::table('visitas_site')->where('data', '>=', now()->subDays(29)->toDateString())->sum('total');

            $topPaginas = DB::table('visitas_site')
                ->where('data', '>=', now()->subDays(29)->toDateString())
                ->groupBy('pagina')->selectRaw('pagina, SUM(total) as total')
                ->orderByDesc('total')->limit(8)->get();
        }

        // ----- Acesso (usuários, perfis e permissões) -----
        $role = 'Spatie\\Permission\\Models\\Role';
        $permission = 'Spatie\\Permission\\Models\\Permission';

        $acesso = [
            'usuarios'   => User::count(),
            'perfis'     => class_exists($role) && Schema::hasTable('roles') ? $role::count() : null,
            'permissoes' => class_exists($permission) && Schema::hasTable('permissions') ? $permission::count() : null,
        ];

        // ----- Pendências e números dos módulos (só aparecem os que existem no seu banco) -----
        $defs = [
            ['Mensagens novas',          'mensagens_contato',  fn ($q) => $q->where('status', 'nova'),                                            'admin.contato.mensagens.index',     'bi-chat-dots',        'warning'],
            ['Pedidos de apoio',         'pedidos_apoio',      fn ($q) => $q->where('status', 'pendente'),                                        'admin.servicos.apoio.index',        'bi-life-preserver',   'warning'],
            ['Pedidos de intérprete',    'pedidos_interprete', fn ($q) => $q->where('status', 'pendente'),                                        'admin.servicos.interprete.index',   'bi-people',           'warning'],
            ['Carteirinhas pendentes',   'pedidos_carteirinha', fn ($q) => $q->where('status', 'pendente'),                                       'admin.servicos.carteirinha.index',  'bi-person-vcard',     'warning'],
            ['Inscrições em cursos (30 dias)', 'inscricoes_cursos', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)),                   'admin.servicos.oficinas.index',     'bi-journal-check',    'info'],
            ['Próximos eventos',         'eventos_calendario', fn ($q) => $q->where('ativo', true)->whereDate('data_inicio', '>=', today()),      'admin.calendario-eventos.index',    'bi-calendar-event',   'primary'],
            ['Próximos jogos',           'futebol_jogos',      fn ($q) => $q->whereIn('situacao', ['agendado', 'adiado'])->whereDate('data_jogo', '>=', today()), 'admin.futebol.jogos.index', 'bi-trophy',          'primary'],
        ];

        $modulos = [];
        foreach ($defs as [$rotulo, $tabela, $filtro, $rota, $icone, $cor]) {
            if (! Schema::hasTable($tabela)) {
                continue;
            }
            $modulos[] = [
                'rotulo' => $rotulo,
                'total'  => $filtro(DB::table($tabela))->count(),
                'url'    => Route::has($rota) ? route($rota) : null,
                'icone'  => $icone,
                'cor'    => $cor,
            ];
        }

        return view('admin.dashboard.index', compact(
            'temVisitas', 'serie', 'visitasHoje', 'visitas30', 'topPaginas', 'acesso', 'modulos'
        ));
    }
}
