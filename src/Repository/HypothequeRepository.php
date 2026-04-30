<?php
declare(strict_types=1);

namespace Foncier\Repository;

use Foncier\Core\Database;
use Foncier\Models\Hypotheque;

/**
 * Repository FONCIER+ — HypothequeRepository
 * Table : hypotheques
 *
 * LECTURE SEULE — Les mutations passent par l'API FastAPI.
 */
class HypothequeRepository
{
    public function __construct(private Database $db) {}

    public function findAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where  = "WHERE 1=1";
        $params = [];
        if (!empty($filters['region'])) {
            $where .= " AND region = :region";
            $params[':region'] = $filters['region'];
        }
        if (!empty($filters['statut'])) {
            $where .= " AND statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        $rows = $this->db->query(
            "SELECT * FROM hypotheques $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            array_merge($params, [':limit' => $limit, ':offset' => $offset])
        );
        return array_map(fn($r) => Hypotheque::fromArray($r), $rows);
    }

    public function findById(string $id): ?Hypotheque
    {
        $row = $this->db->queryOne(
            "SELECT * FROM hypotheques WHERE id = :id",
            [':id' => $id]
        );
        return $row ? Hypotheque::fromArray($row) : null;
    }

    public function findByID(string $val): ?Hypotheque
    {
        $row = $this->db->queryOne(
            "SELECT * FROM hypotheques WHERE id = :val",
            [':val' => $val]
        );
        return $row ? Hypotheque::fromArray($row) : null;
    }

    public function count(array $filters = []): int
    {
        $where  = "WHERE 1=1";
        $params = [];
        if (!empty($filters['region'])) {
            $where .= " AND region = :region";
            $params[':region'] = $filters['region'];
        }
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM hypotheques $where",
            $params
        );
        return (int)($row['total'] ?? 0);
    }
}
