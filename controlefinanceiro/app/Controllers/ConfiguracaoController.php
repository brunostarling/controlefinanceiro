<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\View;
use App\Models\ContaBancaria;

class ConfiguracaoController extends Controller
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

        $contas = new ContaBancaria();

        return View::renderLayout('configuracoes/index', [
            'title' => 'Configurações',
            'layout' => 'layouts/main',
            'user' => $user,
            'contas' => $contas->allByUser((int) $user['id']),
            'status' => Session::flash('status'),
        ]);
    }
}
