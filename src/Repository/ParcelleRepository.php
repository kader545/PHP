<?php
declare(strict_types=1);

namespace Foncier\Repository;

use Foncier\Core\Database;
use Foncier\Models\Parcelle;

/**
 * Repository FONCIER+ — ParcelleRepository
 * Table : parcelles
 *
 * LECTURE SEULE — Les mutations passent par l'API FastAPI.
 */
class ParcelleRepository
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
            "SELECT * FROM parcelles $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            array_merge($params, [':limit' => $limit, ':offset' => $offset])
        );
        return array_map(fn($r) => Parcelle::fromArray($r), $rows);
    }

    public function findById(string $id): ?Parcelle
    {
        $row = $this->db->queryOne(
            "SELECT * FROM parcelles WHERE id = :id",
            [':id' => $id]
        );
        return $row ? Parcelle::fromArray($row) : null;
    }

    public function findByNICAD(string $val): ?Parcelle
    {
        $row = $this->db->queryOne(
            "SELECT * FROM parcelles WHERE nicad = :val",
            [':val' => $val]
        );
        return $row ? Parcelle::fromArray($row) : null;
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
            "SELECT COUNT(*) as total FROM parcelles $where",
            $params
        );
        return (int)($row['total'] ?? 0);
    }
}
