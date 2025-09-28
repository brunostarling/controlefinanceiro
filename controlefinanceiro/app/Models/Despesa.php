<?php

declare(strict_types=1);

namespace App\Models;

class Despesa extends Model
{
    public function latestByUser(int $userId, int $limit = 5): array
    {
        $limit = max(1, $limit);
        $stmt = $this->db->prepare('SELECT * FROM despesas WHERE usuario_id = :usuario_id ORDER BY vencimento DESC LIMIT ' . (int) $limit);
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function total(int $userId): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(valor), 0) FROM despesas WHERE usuario_id = :usuario_id AND status = "pago"');
        $stmt->execute(['usuario_id' => $userId]);
        return (float) $stmt->fetchColumn();
    }

    public function totalsByMonth(int $userId, int $year): array
    {
        $stmt = $this->db->prepare('SELECT MONTH(vencimento) AS mes, SUM(valor) AS total FROM despesas WHERE usuario_id = :usuario_id AND YEAR(vencimento) = :ano GROUP BY MONTH(vencimento)');
        $stmt->execute(['usuario_id' => $userId, 'ano' => $year]);
        return $stmt->fetchAll();
    }

    public function totalsByCategory(int $userId, ?string $from = null, ?string $to = null): array
    {
        $sql = 'SELECT categoria, SUM(valor) AS total FROM despesas WHERE usuario_id = :usuario_id AND categoria IS NOT NULL AND categoria <> ""';
        $params = ['usuario_id' => $userId];

        if ($from) {
            $sql .= ' AND vencimento >= :from';
            $params['from'] = $from;
        }

        if ($to) {
            $sql .= ' AND vencimento <= :to';
            $params['to'] = $to;
        }

        $sql .= ' GROUP BY categoria ORDER BY total DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function upcoming(int $userId, int $days = 7): array
    {
        $limit = date('Y-m-d', strtotime('+' . $days . ' days'));
        $stmt = $this->db->prepare('SELECT * FROM despesas WHERE usuario_id = :usuario_id AND status = "pendente" AND vencimento BETWEEN CURDATE() AND :limit ORDER BY vencimento ASC');
        $stmt->execute(['usuario_id' => $userId, 'limit' => $limit]);
        return $stmt->fetchAll();
    }
}
