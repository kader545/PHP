<?php
$title = 'Alertes Monitoring';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Alertes actives — Détecteurs D1-D6</h2>
        <a href="/monitoring" class="btn btn-outline">← Retour monitoring</a>
    </div>
    <?php foreach ($data['alertes'] ?? [] as $alerte): ?>
    <div class="alert alert-<?= ($alerte['niveau'] ?? '') === 'CRITIQUE' ? 'error' : 'warn' ?>"
         style="margin:8px 16px">
        <strong><?= htmlspecialchars($alerte['detecteur'] ?? '') ?></strong>
        [<?= htmlspecialchars($alerte['niveau'] ?? '') ?>] —
        <?= htmlspecialchars($alerte['message'] ?? '') ?>
        <small style="float:right;opacity:.7">
            <?= htmlspecialchars(substr($alerte['created_at'] ?? '',0,16)) ?>
        </small>
    </div>
    <?php endforeach; ?>
    <?php if (empty($data['alertes'])): ?>
    <div class="alert alert-success" style="margin:16px">
        ✓ Aucune alerte active — Tous les détecteurs OK
    </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
