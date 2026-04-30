<?php
$title = 'Dépôt Communal — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Dépôt Communal') ?></h2>
        <div>
            <a href="/commune" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>Numéro</th>
                <td><?= htmlspecialchars((string)($item['id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Demandeur</th>
                <td><?= htmlspecialchars((string)($item['demandeur'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type_depot'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Localité</th>
                <td><?= htmlspecialchars((string)($item['localite'] ?? '—')) ?></td>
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
                <th>Date</th>
                <td><?= htmlspecialchars((string)($item['created_at'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
