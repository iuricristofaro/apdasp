<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * Conta as visitas às páginas públicas (uma linha por dia e por página).
 * Ignora: admin, login, requisições que não são GET, AJAX, robôs e respostas que não são 200.
 * Não grava IP, cookie ou dados pessoais.
 */
class RegistrarVisita
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    // Roda depois que a resposta já foi enviada: não atrasa a página.
    public function terminate(Request $request, Response $response): void
    {
        try {
            if (! $request->isMethod('GET') || $request->ajax() || $response->getStatusCode() !== 200) {
                return;
            }

            $nome = $request->route()?->getName();
            if (! $nome || str_starts_with($nome, 'admin.') || in_array($nome, ['login', 'logout', 'password.request', 'password.reset', 'verification.notice'], true)) {
                return;
            }

            if (preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor|curl|wget/i', (string) $request->userAgent())) {
                return;
            }

            if (! Schema::hasTable('visitas_site')) {
                return;
            }

            $data = now()->toDateString();
            $pagina = mb_substr($nome, 0, 120);

            DB::table('visitas_site')->insertOrIgnore(['data' => $data, 'pagina' => $pagina, 'total' => 0]);
            DB::table('visitas_site')->where('data', $data)->where('pagina', $pagina)->increment('total');
        } catch (\Throwable $e) {
            // Contar visita nunca pode derrubar o site.
            report($e);
        }
    }
}
