<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Usuario;

class Auth
{
    private Usuario $users;

    public function __construct()
    {
        $this->users = new Usuario();
    }

    public function check(): bool
    {
        return (bool) Session::get('user');
    }

    public function user(): ?array
    {
        return Session::get('user');
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['senha'])) {
            return false;
        }

        Session::set('user', [
            'id' => $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'perfil' => $user['perfil'],
        ]);

        return true;
    }

    public function logout(): void
    {
        Session::forget('user');
    }
}
