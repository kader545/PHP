<?php
$title = 'Litige Foncier — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Litige Foncier') ?></h2>
        <div>
            <a href="/justice" class="btn btn-outline">← Retour</a>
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
                <th>Parcelle</th>
                <td><?= htmlspecialchars((string)($item['parcelle_id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Demandeur</th>
                <td><?= htmlspecialchars((string)($item['demandeur'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Défendeur</th>
                <td><?= htmlspecialchars((string)($item['defendeur'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Motif</th>
                <td><?= htmlspecialchars((string)($item['motif'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Base juridique</th>
                <td><?= htmlspecialchars((string)($item['base_juridique'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Statut</th>
                <td><?= htmlspecialchars((string)($item['statut'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Date ouverture</th>
                <td><?= htmlspecialchars((string)($item['created_at'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
