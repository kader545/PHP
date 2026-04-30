<?php
$title = 'Dossier Migration WF30 — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Dossier Migration WF30') ?></h2>
        <div>
            <a href="/dar" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>ID</th>
                <td><?= htmlspecialchars((string)($item['id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Module source</th>
                <td><?= htmlspecialchars((string)($item['module'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Statut</th>
                <td><?= htmlspecialchars((string)($item['statut'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Étape courante</th>
                <td><?= htmlspecialchars((string)($item['etape_courante'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>GCP définis</th>
                <td><?= htmlspecialchars((string)($item['gcp_count'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Description</th>
                <td><?= htmlspecialchars((string)($item['description'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Date</th>
                <td><?= htmlspecialchars((string)($item['created_at'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
