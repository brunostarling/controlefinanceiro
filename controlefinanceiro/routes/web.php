<?php

use App\Controllers\AuthController;
use App\Controllers\ConfiguracaoController;
use App\Controllers\DashboardController;
use App\Controllers\DespesaController;
use App\Controllers\InvestimentoController;
use App\Controllers\OrcamentoController;
use App\Controllers\ProjetoController;
use App\Controllers\ReceitaController;
use App\Controllers\RelatorioController;
use App\Core\Auth;
use App\Core\Router;
use App\Core\View;

/** @var Router $router */
/** @var Auth $auth */

$authController = new AuthController($auth);
$dashboardController = new DashboardController($auth);
$receitaController = new ReceitaController($auth);
$despesaController = new DespesaController($auth);
$investimentoController = new InvestimentoController($auth);
$projetoController = new ProjetoController($auth);
$orcamentoController = new OrcamentoController($auth);
$relatorioController = new RelatorioController($auth);
$configController = new ConfiguracaoController($auth);

$router->get('/', function () use ($auth) {
    if ($auth->check()) {
        redirect('/dashboard');
    }
    redirect('/login');
});

$router->get('/login', fn () => $authController->showLogin());
$router->post('/login', fn () => $authController->login());
$router->get('/register', fn () => $authController->showRegister());
$router->post('/register', fn () => $authController->register());
$router->get('/logout', fn () => $authController->logout());
$router->get('/forgot-password', fn () => View::renderLayout('auth/forgot', ['title' => 'Recuperar senha', 'layout' => 'layouts/auth']));

$router->get('/dashboard', fn () => $dashboardController->index());
$router->get('/receitas', fn () => $receitaController->index());
$router->get('/despesas', fn () => $despesaController->index());
$router->get('/investimentos', fn () => $investimentoController->index());
$router->get('/projetos', fn () => $projetoController->index());
$router->get('/orcamentos', fn () => $orcamentoController->index());
$router->get('/relatorios', fn () => $relatorioController->index());
$router->get('/configuracoes', fn () => $configController->index());
