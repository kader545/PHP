<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — AnnfArchive
 * Table : annf_archive_links
 */
class AnnfArchive
{
    public ?string $id = null;
    public ?string $ida = null;
    public ?string $type_archive = null;
    public ?string $module_source = null;
    public ?string $document_id = null;
    public ?string $hash_document = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'ida' => \$row['ida'] ?? null,
            'type_archive' => \$row['type_archive'] ?? null,
            'module_source' => \$row['module_source'] ?? null,
            'document_id' => \$row['document_id'] ?? null,
            'hash_document' => \$row['hash_document'] ?? null,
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
            'ida' => \$this->ida,
            'type_archive' => \$this->type_archive,
            'module_source' => \$this->module_source,
            'document_id' => \$this->document_id,
            'hash_document' => \$this->hash_document,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
