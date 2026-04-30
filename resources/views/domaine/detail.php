<?php
$title = 'Dossier Domaine — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Dossier Domaine') ?></h2>
        <div>
            <a href="/domaine" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>Référence</th>
                <td><?= htmlspecialchars((string)($item['id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type de procédure</th>
                <td><?= htmlspecialchars((string)($item['type'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Parcelle</th>
                <td><?= htmlspecialchars((string)($item['parcelle_id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Demandeur</th>
                <td><?= htmlspecialchars((string)($item['demandeur'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Description</th>
                <td><?= htmlspecialchars((string)($item['description'] ?? '—')) ?></td>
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
