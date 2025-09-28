<?php

declare(strict_types=1);

namespace App\Models;

class Projeto extends Model
{
    public function allByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM projetos WHERE usuario_id = :usuario_id ORDER BY criado_em DESC');
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function rentabilidade(int $userId): array
    {
        $stmt = $this->db->prepare('
            SELECT p.id,
                   p.nome,
                   COALESCE((SELECT SUM(valor) FROM receitas r WHERE r.projeto_id = p.id), 0) AS total_receitas,
                   COALESCE((SELECT SUM(valor) FROM despesas d WHERE d.projeto_id = p.id), 0) AS total_despesas,
                   COALESCE((SELECT SUM(valor) FROM receitas r WHERE r.projeto_id = p.id), 0)
                   - COALESCE((SELECT SUM(valor) FROM despesas d WHERE d.projeto_id = p.id), 0) AS rentabilidade
            FROM projetos p
            WHERE p.usuario_id = :usuario_id
            ORDER BY rentabilidade DESC
        ');
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }
}
