<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Projeto;
use App\Models\Receita;

class ReceitaController extends Controller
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

        $receitas = new Receita();
        $projetos = new Projeto();

        return View::renderLayout('receitas/index', [
            'title' => 'Receitas',
            'layout' => 'layouts/main',
            'user' => $user,
            'items' => $receitas->latestByUser((int) $user['id'], 50),
            'projetos' => $projetos->allByUser((int) $user['id']),
        ]);
    }
}
