<?php
$title = 'Archive ANNF — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Archive ANNF') ?></h2>
        <div>
            <a href="/annf" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>IDA</th>
                <td><?= htmlspecialchars((string)($item['ida'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type_archive'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Module source</th>
                <td><?= htmlspecialchars((string)($item['module_source'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Document ID</th>
                <td><?= htmlspecialchars((string)($item['document_id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Hash SHA-256</th>
                <td><?= htmlspecialchars((string)($item['hash_document'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Date archivage</th>
                <td><?= htmlspecialchars((string)($item['created_at'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
