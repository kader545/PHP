<?php
$title = 'Géométrie BGU — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Géométrie BGU') ?></h2>
        <div>
            <a href="/bgu" class="btn btn-outline">← Retour</a>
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
                <th>Parcelle</th>
                <td><?= htmlspecialchars((string)($item['parcelle_id'] ?? '—')) ?></td>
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
                <th>Hash scellement</th>
                <td><?= htmlspecialchars((string)($item['scellement_hash'] ?? '—')) ?></td>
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
