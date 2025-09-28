<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Investimento;

class InvestimentoController extends Controller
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

        $investimentos = new Investimento();
        $ano = (int) date('Y');

        return View::renderLayout('investimentos/index', [
            'title' => 'Investimentos',
            'layout' => 'layouts/main',
            'user' => $user,
            'total' => $investimentos->total((int) $user['id']),
            'aportesMensais' => $investimentos->aportesPorMes((int) $user['id'], $ano),
        ]);
    }
}
