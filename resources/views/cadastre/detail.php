<?php
$title = 'Parcelle Cadastrale — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Parcelle Cadastrale') ?></h2>
        <div>
            <a href="/cadastre" class="btn btn-outline">← Retour</a>
        </div>
    </div>
    <div class="card-body">
        <table class="detail-table">
            <tbody>
            <tr>
                <th>NICAD</th>
                <td><?= htmlspecialchars((string)($item['nicad'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Commune</th>
                <td><?= htmlspecialchars((string)($item['commune_id'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Lot</th>
                <td><?= htmlspecialchars((string)($item['lot'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Parcelle</th>
                <td><?= htmlspecialchars((string)($item['numero'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Superficie m²</th>
                <td><?= htmlspecialchars((string)($item['superficie_m2'] ?? '—')) ?></td>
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
                <th>Date création</th>
                <td><?= htmlspecialchars((string)($item['created_at'] ?? '—')) ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
