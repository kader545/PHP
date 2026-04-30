<?php
/**
 * FONCIER+ — Vue détail Tableau de bord national
 */
$title = 'Tableau de bord national — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Nouveau') ?></h2>
        <div class="actions">
            <a href="/dashboard" class="btn btn-outline">← Retour</a>
            <a href="/dashboard/<?= htmlspecialchars($item['id'] ?? '') ?>/modifier"
               class="btn btn-primary">Modifier</a>
        </div>
    </div>
    <table class="detail-table">
        <tbody>
                <tr>
                    <th>KPI</th>
                    <td><?= htmlspecialchars((string)($item['kpi'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Valeur</th>
                    <td><?= htmlspecialchars((string)($item['valeur'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Variation</th>
                    <td><?= htmlspecialchars((string)($item['variation'] ?? '—')) ?></td>
                </tr>
                <tr>
                    <th>Région</th>
                    <td><?= htmlspecialchars((string)($item['région'] ?? '—')) ?></td>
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
