<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Despesa;
use App\Models\Investimento;
use App\Models\Projeto;
use App\Models\Receita;

class DashboardController extends Controller
{
    public function __construct(private Auth $auth)
    {
    }

    public function index(): string
    {
        $user = $this->auth->user();
        if (!$user) {
            redirect('/login');
        }

        $userId = (int) $user['id'];
        $receitas = new Receita();
        $despesas = new Despesa();
        $investimentos = new Investimento();
        $projetos = new Projeto();

        $saldo = $receitas->total($userId) - $despesas->total($userId) + $investimentos->total($userId);
        $receitaTotal = $receitas->total($userId);
        $despesaTotal = $despesas->total($userId);
        $investimentoTotal = $investimentos->total($userId);

        $now = new \DateTimeImmutable();
        $year = (int) $now->format('Y');

        return View::renderLayout('dashboard/index', [
            'title' => 'Dashboard',
            'layout' => 'layouts/main',
            'user' => $user,
            'cards' => [
                ['label' => 'Saldo atual', 'value' => $saldo, 'icon' => 'wallet'],
                ['label' => 'Receitas', 'value' => $receitaTotal, 'icon' => 'trending_up'],
                ['label' => 'Despesas', 'value' => $despesaTotal, 'icon' => 'trending_down'],
                ['label' => 'Investimentos', 'value' => $investimentoTotal, 'icon' => 'savings'],
            ],
            'receitasMensais' => $receitas->totalsByMonth($userId, $year),
            'despesasMensais' => $despesas->totalsByMonth($userId, $year),
            'despesasPorCategoria' => $despesas->totalsByCategory($userId),
            'despesasPendentes' => $despesas->upcoming($userId),
            'projetosRentabilidade' => $projetos->rentabilidade($userId),
            'receitasRecentes' => $receitas->latestByUser($userId),
        ]);
    }
}
