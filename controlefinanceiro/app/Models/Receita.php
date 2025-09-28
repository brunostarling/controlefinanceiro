<?php

declare(strict_types=1);

namespace App\Models;

class Receita extends Model
{
    public function latestByUser(int $userId, int $limit = 5): array
    {
        $limit = max(1, $limit);
        $stmt = $this->db->prepare('SELECT * FROM receitas WHERE usuario_id = :usuario_id ORDER BY data DESC LIMIT ' . (int) $limit);
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function totalsByMonth(int $userId, int $year): array
    {
        $stmt = $this->db->prepare('SELECT MONTH(data) AS mes, SUM(valor) AS total FROM receitas WHERE usuario_id = :usuario_id AND YEAR(data) = :ano GROUP BY MONTH(data)');
        $stmt->execute(['usuario_id' => $userId, 'ano' => $year]);
        return $stmt->fetchAll();
    }

    public function total(int $userId): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(valor), 0) FROM receitas WHERE usuario_id = :usuario_id AND status = "pago"');
        $stmt->execute(['usuario_id' => $userId]);
        return (float) $stmt->fetchColumn();
    }
}
