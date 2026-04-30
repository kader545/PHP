<?php
$title = 'Workflows actifs';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Instances de workflows</h2>
        <span class="badge badge-info"><?= count($data['items'] ?? []) ?> actives</span>
    </div>
    <div class="table-responsive">
        <table>
            <thead><tr>
                <th>Code WF</th><th>Entité</th><th>Statut</th>
                <th>Étape courante</th><th>Créé le</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($data['items'] ?? [] as $wf): ?>
            <?php $sclass = match($wf['statut'] ?? '') {
                'EN_COURS'  => 'badge-info',
                'SUSPENDU'  => 'badge-warn',
                'TERMINE'   => 'badge-ok',
                'ANNULE'    => 'badge-error',
                default     => 'badge-gray'
            }; ?>
            <tr>
                <td><strong><?= htmlspecialchars($wf['workflow_code'] ?? '') ?></strong></td>
                <td style="font-size:11px"><?= htmlspecialchars(substr($wf['entite_id'] ?? '',0,20)) ?></td>
                <td><span class="badge <?= $sclass ?>"><?= htmlspecialchars($wf['statut'] ?? '') ?></span></td>
                <td><?= htmlspecialchars($wf['etape_courante'] ?? '—') ?></td>
                <td><?= htmlspecialchars(substr($wf['created_at'] ?? '',0,10)) ?></td>
                <td><a href="/workflows/<?= htmlspecialchars($wf['id'] ?? '') ?>" class="btn-icon">👁</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
