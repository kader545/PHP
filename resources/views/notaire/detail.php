<?php
$title = 'Dossier Notarial — Détail';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2><?= htmlspecialchars($item['id'] ?? 'Dossier Notarial') ?></h2>
        <div>
            <a href="/notaire" class="btn btn-outline">← Retour</a>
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
                <th>Type</th>
                <td><?= htmlspecialchars((string)($item['type_acte'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Vendeur/Donateur</th>
                <td><?= htmlspecialchars((string)($item['partie_a'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Acheteur/Bénéficiaire</th>
                <td><?= htmlspecialchars((string)($item['partie_b'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Parcelle NICAD</th>
                <td><?= htmlspecialchars((string)($item['nicad'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>NUS CCFM</th>
                <td><?= htmlspecialchars((string)($item['nus_ccfm'] ?? '—')) ?></td>
            </tr>
            <tr>
                <th>Montant FCFA</th>
                <td><?= htmlspecialchars((string)($item['montant_fcfa'] ?? '—')) ?></td>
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
