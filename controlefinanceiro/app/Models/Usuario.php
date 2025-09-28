<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Usuario extends Model
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO usuarios (nome, email, senha, perfil, criado_em) VALUES (:nome, :email, :senha, :perfil, NOW())');
        $stmt->execute([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha' => password_hash($data['senha'], PASSWORD_DEFAULT),
            'perfil' => $data['perfil'] ?? 'usuario',
        ]);

        return (int) $this->db->lastInsertId();
    }
}
