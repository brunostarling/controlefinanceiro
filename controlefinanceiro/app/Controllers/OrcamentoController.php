<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\View;
use App\Models\Orcamento;

class OrcamentoController extends Controller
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

        $orcamentos = new Orcamento();

        return View::renderLayout('orcamentos/index', [
            'title' => 'Orçamentos & Propostas',
            'layout' => 'layouts/main',
            'user' => $user,
            'items' => $orcamentos->latestByUser((int) $user['id']),
        ]);
    }
}
