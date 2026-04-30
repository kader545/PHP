<?php
$title = 'Hypothèque — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Hypothèque') ?></h2>
        <div>
            <a href="/banque" class="btn btn-outline">← Retour</a>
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
                <th>Montant</th>
                <td><?= htmlspecialchars((string)($item['montant_pret'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Taux (%)</th>
                <td><?= htmlspecialchars((string)($item['taux_interet'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Durée (mois)</th>
                <td><?= htmlspecialchars((string)($item['duree_mois'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type_hypotheque'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>NUS CCFM</th>
                <td><?= htmlspecialchars((string)($item['nus_ccfm'] ?? '—')) ?></td>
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
