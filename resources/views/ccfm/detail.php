<?php
/**
 * FONCIER+ — Vue détail Demandes CCFM
 */
$title = 'Demandes CCFM — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Nouveau') ?></h2>
        <div class="actions">
            <a href="/ccfm" class="btn btn-outline">← Retour</a>
            <a href="/ccfm/<?= htmlspecialchars($item['id'] ?? '') ?>/modifier"
               class="btn btn-primary">Modifier</a>
        </div>
    </div>
    <table class="detail-table">
        <tbody>
                <tr>
                    <th>NUS</th>
                    <td><?= htmlspecialchars((string)($item['nus'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Demandeur</th>
                    <td><?= htmlspecialchars((string)($item['demandeur'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Localité</th>
                    <td><?= htmlspecialchars((string)($item['localité'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Superficie m²</th>
                    <td><?= htmlspecialchars((string)($item['superficie_m2'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>État</th>
                    <td><?= htmlspecialchars((string)($item['état'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Date</th>
                    <td><?= htmlspecialchars((string)($item['date'] ?? '—')) ?></td>
                </tr>
        </tbody>
    </table>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
