<?php

declare(strict_types=1);

namespace App\Models;

class Investimento extends Model
{
    public function total(int $userId): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(valor), 0) FROM investimentos WHERE usuario_id = :usuario_id');
        $stmt->execute(['usuario_id' => $userId]);
        return (float) $stmt->fetchColumn();
    }

    public function aportesPorMes(int $userId, int $ano): array
    {
        $stmt = $this->db->prepare('SELECT MONTH(data_aporte) AS mes, SUM(valor) AS total FROM investimentos WHERE usuario_id = :usuario_id AND YEAR(data_aporte) = :ano GROUP BY MONTH(data_aporte)');
        $stmt->execute(['usuario_id' => $userId, 'ano' => $ano]);
        return $stmt->fetchAll();
    }
}
