<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Despesa;
use App\Models\Projeto;

class DespesaController extends Controller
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

        $despesas = new Despesa();
        $projetos = new Projeto();

        return View::renderLayout('despesas/index', [
            'title' => 'Despesas',
            'layout' => 'layouts/main',
            'user' => $user,
            'items' => $despesas->latestByUser((int) $user['id'], 50),
            'projetos' => $projetos->allByUser((int) $user['id']),
        ]);
    }
}
