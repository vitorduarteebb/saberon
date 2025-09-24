<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        // Usuário (para saudação)
        $user = DB::table('users')->orderBy('id')->first();

        // Estatísticas reais
        $totalUsuarios = (int) DB::table('users')->count();
        $novosUsuarios = (int) DB::table('users')->where('created_at', '>=', now()->subDays(28))->count();
        $certificadosAtivos = (int) DB::table('vitrine_produtos')->where('certificado_ativo', 1)->count();
        $emailsInvalidos = (int) DB::table('users')->whereRaw("email NOT LIKE '%@%' OR email LIKE '% %'")->count();
        $interacoes = (int) DB::table('user_favorites')->count();
        $acessos30 = $interacoes; // proxy simples

        $stats = [
            'total_usuarios' => $totalUsuarios,
            'novos_usuarios' => $novosUsuarios,
            'certificates_issued' => $certificadosAtivos,
            'invalid_emails' => $emailsInvalidos,
            'interactions' => $interacoes,
            'accesses_30_days' => $acessos30,
        ];

        // Distribuição de cadastros por período
        $today = DB::table('users')->whereDate('created_at', now()->toDateString())->count();
        $yesterday = DB::table('users')->whereDate('created_at', now()->subDay()->toDateString())->count();
        $twoToSeven = DB::table('users')->whereBetween('created_at', [now()->subDays(7), now()->subDays(2)])->count();
        $sevenToFourteen = DB::table('users')->whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();
        $fourteenToThirty = DB::table('users')->whereBetween('created_at', [now()->subDays(30), now()->subDays(14)])->count();
        $sum = max(1, $today + $yesterday + $twoToSeven + $sevenToFourteen + $fourteenToThirty);
        $accessData = [
            'Hoje' => ['count' => $today, 'percentage' => number_format($today*100/$sum, 1), 'color' => 'bg-primary'],
            'Ontem' => ['count' => $yesterday, 'percentage' => number_format($yesterday*100/$sum, 1), 'color' => 'bg-primary'],
            '2 a 7 dias' => ['count' => $twoToSeven, 'percentage' => number_format($twoToSeven*100/$sum, 1), 'color' => 'bg-primary'],
            '7 a 14 dias' => ['count' => $sevenToFourteen, 'percentage' => number_format($sevenToFourteen*100/$sum, 1), 'color' => 'bg-orange-500'],
            '14 a 30 dias' => ['count' => $fourteenToThirty, 'percentage' => number_format($fourteenToThirty*100/$sum, 1), 'color' => 'bg-orange-500'],
        ];

        // Dados mensais (12 meses) para Chart.js (cadastros x favoritos)
        $months = [];
        $seriesUsers = [];
        $seriesFavs = [];
        for ($i = 11; $i >= 0; $i--) {
            $label = now()->subMonths($i)->format('M');
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();
            $months[] = $label;
            $seriesUsers[] = (int) DB::table('users')->whereBetween('created_at', [$start, $end])->count();
            $seriesFavs[] = (int) DB::table('user_favorites')->whereBetween('created_at', [$start, $end])->count();
        }

        // Rankings reais (proxies): produtos mais favoritados e usuários que mais favoritaram
        $rankingPoints = DB::table('user_favorites')
            ->select('vitrine_produtos.produto_nome as name', DB::raw('COUNT(user_favorites.id) as pontos'))
            ->join('vitrine_produtos', 'vitrine_produtos.id', '=', 'user_favorites.produto_id')
            ->groupBy('vitrine_produtos.produto_nome')
            ->orderByDesc('pontos')
            ->limit(6)->get()->map(function($r){ return ['name'=>$r->name, 'pontos'=>$r->pontos]; })->toArray();

        $rankingEngagement = DB::table('user_favorites')
            ->select('users.name as name', DB::raw('COUNT(user_favorites.id) as aulas_assistidas'))
            ->join('users', 'users.id', '=', 'user_favorites.user_id')
            ->groupBy('users.name')
            ->orderByDesc('aulas_assistidas')
            ->limit(6)->get()->map(function($r){ return ['name'=>$r->name, 'aulas_assistidas'=>$r->aulas_assistidas]; })->toArray();

        return view('admin.dashboard', compact('user','stats','accessData','rankingPoints','rankingEngagement','months','seriesUsers','seriesFavs'));
    }

    private function getCertificatesIssued()
    {
        try {
            // Simular dados de certificados emitidos
            return 15;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getInvalidEmails()
    {
        try {
            // Simular dados de emails inválidos
            return 3;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getInteractions()
    {
        try {
            // Simular dados de interações
            return 127;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getAccesses30Days()
    {
        try {
            // Simular dados de acessos dos últimos 30 dias
            return 89;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getChartData()
    {
        try {
            // Dados simulados do gráfico de evolução de alunos
            return [
                'Out' => ['count' => 2, 'height' => 20],
                'Nov' => ['count' => 1, 'height' => 10],
                'Dez' => ['count' => 0, 'height' => 5],
                'Jan' => ['count' => 0, 'height' => 5],
                'Fev' => ['count' => 0, 'height' => 5],
                'Mar' => ['count' => 0, 'height' => 5],
                'Abr' => ['count' => 0, 'height' => 5],
                'Mai' => ['count' => 0, 'height' => 5],
                'Jun' => ['count' => 0, 'height' => 5],
                'Jul' => ['count' => 0, 'height' => 5],
                'Ago' => ['count' => 0, 'height' => 5],
                'Set' => ['count' => 0, 'height' => 5],
            ];
        } catch (\Exception $e) {
            return [
                'Out' => ['count' => 2, 'height' => 20],
                'Nov' => ['count' => 1, 'height' => 10],
                'Dez' => ['count' => 0, 'height' => 5],
                'Jan' => ['count' => 0, 'height' => 5],
                'Fev' => ['count' => 0, 'height' => 5],
                'Mar' => ['count' => 0, 'height' => 5],
                'Abr' => ['count' => 0, 'height' => 5],
                'Mai' => ['count' => 0, 'height' => 5],
                'Jun' => ['count' => 0, 'height' => 5],
                'Jul' => ['count' => 0, 'height' => 5],
                'Ago' => ['count' => 0, 'height' => 5],
                'Set' => ['count' => 0, 'height' => 5],
            ];
        }
    }

    private function getAccessData()
    {
        try {
            // Dados simulados de acesso por período
            return [
                'Hoje' => ['count' => 1, 'percentage' => '3.8', 'color' => 'bg-blue-500'],
                'Ontem' => ['count' => 2, 'percentage' => '7.7', 'color' => 'bg-blue-500'],
                '2 a 7 dias' => ['count' => 14, 'percentage' => '53.8', 'color' => 'bg-orange-500'],
                '7 a 14 dias' => ['count' => 4, 'percentage' => '15.4', 'color' => 'bg-orange-500'],
                '14 a 30 dias' => ['count' => 5, 'percentage' => '19.2', 'color' => 'bg-orange-500'],
            ];
        } catch (\Exception $e) {
            return [
                'Hoje' => ['count' => 1, 'percentage' => '3.8', 'color' => 'bg-blue-500'],
                'Ontem' => ['count' => 2, 'percentage' => '7.7', 'color' => 'bg-blue-500'],
                '2 a 7 dias' => ['count' => 14, 'percentage' => '53.8', 'color' => 'bg-orange-500'],
                '7 a 14 dias' => ['count' => 4, 'percentage' => '15.4', 'color' => 'bg-orange-500'],
                '14 a 30 dias' => ['count' => 5, 'percentage' => '19.2', 'color' => 'bg-orange-500'],
            ];
        }
    }

    private function getRankingPoints()
    {
        try {
            // Dados simulados de ranking de pontos
            return [
                ['name' => 'Mônica N', 'position' => 1, 'points' => 1250],
                ['name' => 'Carlos M', 'position' => 2, 'points' => 1100],
                ['name' => 'Geovana E', 'position' => 3, 'points' => 980],
            ];
        } catch (\Exception $e) {
            return [
                ['name' => 'Mônica N', 'position' => 1, 'points' => 1250],
                ['name' => 'Carlos M', 'position' => 2, 'points' => 1100],
                ['name' => 'Geovana E', 'position' => 3, 'points' => 980],
            ];
        }
    }

    private function getRankingEngagement()
    {
        try {
            // Dados simulados de ranking de engajamento
            return [
                ['name' => 'Maria S', 'position' => 1, 'classes' => 45],
                ['name' => 'Mônica N', 'position' => 2, 'classes' => 38],
                ['name' => 'Caciana R', 'position' => 3, 'classes' => 32],
            ];
        } catch (\Exception $e) {
            return [
                ['name' => 'Maria S', 'position' => 1, 'classes' => 45],
                ['name' => 'Mônica N', 'position' => 2, 'classes' => 38],
                ['name' => 'Caciana R', 'position' => 3, 'classes' => 32],
            ];
        }
    }
}
