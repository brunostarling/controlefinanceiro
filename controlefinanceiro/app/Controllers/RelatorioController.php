<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;

class RelatorioController extends Controller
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

        return View::renderLayout('relatorios/index', [
            'title' => 'Relatórios',
            'layout' => 'layouts/main',
            'user' => $user,
        ]);
    }
}
