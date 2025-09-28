<?php

declare(strict_types=1);

namespace App\Models;

class ContaBancaria extends Model
{
    public function allByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM contas_bancarias WHERE usuario_id = :usuario_id ORDER BY banco');
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }
}
