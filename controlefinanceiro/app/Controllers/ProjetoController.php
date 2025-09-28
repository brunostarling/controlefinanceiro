<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Projeto;

class ProjetoController extends Controller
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

        $projetos = new Projeto();

        return View::renderLayout('projetos/index', [
            'title' => 'Projetos',
            'layout' => 'layouts/main',
            'user' => $user,
            'items' => $projetos->rentabilidade((int) $user['id']),
        ]);
    }
}
