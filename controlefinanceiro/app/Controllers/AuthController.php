<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function __construct(private Auth $auth)
    {
    }

    public function showLogin(): string
    {
        return View::renderLayout('auth/login', [
            'title' => 'Entrar',
            'layout' => 'layouts/auth',
            'error' => Session::flash('error'),
            'status' => Session::flash('status'),
        ]);
    }

    public function login(): ?string
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!Validator::email($email) || !Validator::required($password)) {
            Session::flash('error', 'Informe um e-mail válido e a senha.');
            redirect('/login');
            return null;
        }

        if (!$this->auth->attempt($email, $password)) {
            Session::flash('error', 'Credenciais inválidas.');
            redirect('/login');
            return null;
        }

        redirect('/dashboard');
        return null;
    }

    public function showRegister(): string
    {
        return View::renderLayout('auth/register', [
            'title' => 'Criar conta',
            'layout' => 'layouts/auth',
            'error' => Session::flash('error'),
            'status' => Session::flash('status'),
        ]);
    }

    public function register(): ?string
    {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        if (!$nome || !Validator::email($email) || strlen($password) < 6 || $password !== $passwordConfirmation) {
            Session::flash('error', 'Verifique os dados informados. A senha deve ter pelo menos 6 caracteres.');
            redirect('/register');
            return null;
        }

        $users = new Usuario();
        if ($users->findByEmail($email)) {
            Session::flash('error', 'Já existe um usuário com esse e-mail.');
            redirect('/register');
            return null;
        }

        $users->create([
            'nome' => $nome,
            'email' => $email,
            'senha' => $password,
            'perfil' => 'usuario',
        ]);

        Session::flash('status', 'Cadastro realizado! Faça login.');
        redirect('/login');
        return null;
    }

    public function logout(): ?string
    {
        $this->auth->logout();
        Session::flash('status', 'Sessão finalizada. Até breve!');
        redirect('/login');
        return null;
    }
}
