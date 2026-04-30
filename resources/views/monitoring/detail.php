<?php
$title = 'Alerte Monitoring — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Alerte Monitoring') ?></h2>
        <div>
            <a href="/monitoring" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>Détecteur</th>
                <td><?= htmlspecialchars((string)($item['detecteur'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Niveau</th>
                <td><?= htmlspecialchars((string)($item['niveau'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Message</th>
                <td><?= htmlspecialchars((string)($item['message'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Statut</th>
                <td><?= htmlspecialchars((string)($item['statut'] ?? '—')) ?></td>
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
