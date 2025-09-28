<?php

declare(strict_types=1);

namespace App\Models;

class Orcamento extends Model
{
    public function latestByUser(int $userId, int $limit = 5): array
    {
        $limit = max(1, $limit);
        $stmt = $this->db->prepare('SELECT * FROM orcamentos WHERE usuario_id = :usuario_id ORDER BY criado_em DESC LIMIT ' . (int) $limit);
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }
}
