<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — AuditLog
 * Table : audit_immutable
 */
class AuditLog
{
    public ?string $id = null;
    public ?string $table_name = null;
    public ?string $record_id = null;
    public ?string $action = null;
    public ?string $old_data = null;
    public ?string $new_data = null;
    public ?string $user_id = null;
    public ?string $hash = null;
    public ?string $hash_precedent = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'table_name' => \$row['table_name'] ?? null,
            'record_id' => \$row['record_id'] ?? null,
            'action' => \$row['action'] ?? null,
            'old_data' => \$row['old_data'] ?? null,
            'new_data' => \$row['new_data'] ?? null,
            'user_id' => \$row['user_id'] ?? null,
            'hash' => \$row['hash'] ?? null,
            'hash_precedent' => \$row['hash_precedent'] ?? null,
            'created_at' => \$row['created_at'] ?? null,
        ] as $key => $val) {
            $m->$key = $val !== null ? (string)$val : null;
        }
        return $m;
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => \$this->id,
            'table_name' => \$this->table_name,
            'record_id' => \$this->record_id,
            'action' => \$this->action,
            'old_data' => \$this->old_data,
            'new_data' => \$this->new_data,
            'user_id' => \$this->user_id,
            'hash' => \$this->hash,
            'hash_precedent' => \$this->hash_precedent,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
