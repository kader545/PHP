<?php
$title = 'Administration — FONCIER+';
ob_start();
?>
<div class="dashboard-grid">
    <div class="card span-full">
        <div class="card-header">
            <h2>Administration FONCIER+</h2>
            <span class="badge badge-ok">ADMIN</span>
        </div>
    </div>
    <?php foreach ([
        ['Utilisateurs',   '/admin/users',   '👤', 'Gérer les 29 comptes'],
        ['Règles métier',  '/admin/regles',  '⚙',  'SQL Sandbox'],
        ['Verrous',        '/admin/locks',   '🔒', 'Entity locks actifs'],
        ['Monitoring',     '/monitoring',    '📊', 'Alertes D1-D6'],
        ['Risk Engine',    '/risk',          '🎯', 'Scores de risque'],
        ['Workflows',      '/workflows',     '🔄', 'Instances actives'],
    ] as [$lbl, $url, $icon, $desc]): ?>
    <div class="card" style="text-align:center;padding:24px">
        <div style="font-size:36px;margin-bottom:8px"><?= $icon ?></div>
        <div style="font-weight:700;color:var(--col-green)"><?= $lbl ?></div>
        <div style="font-size:12px;color:#6b7280;margin:6px 0 16px"><?= $desc ?></div>
        <a href="<?= $url ?>" class="btn btn-primary" style="font-size:12px">Accéder</a>
    </div>
    <?php endforeach; ?>
</div>
<style>
.dashboard-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.span-full{grid-column:1/-1}
@media(max-width:768px){.dashboard-grid{grid-template-columns:1fr 1fr}}
</style>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
