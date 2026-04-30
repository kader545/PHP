<?php
$title = 'Arrêté Foncier — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Arrêté Foncier') ?></h2>
        <div>
            <a href="/urbanisme" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>Numéro</th>
                <td><?= htmlspecialchars((string)($item['numero'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Commune</th>
                <td><?= htmlspecialchars((string)($item['commune_id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Date signature</th>
                <td><?= htmlspecialchars((string)($item['date_signature'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Statut</th>
                <td><?= htmlspecialchars((string)($item['statut'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Région</th>
                <td><?= htmlspecialchars((string)($item['region'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Observations</th>
                <td><?= htmlspecialchars((string)($item['observations'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
