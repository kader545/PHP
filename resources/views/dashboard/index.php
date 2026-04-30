<?php
$title = 'Tableau de bord national — FONCIER+';
ob_start();
?>
<div class="dashboard-grid">

    <!-- Titre -->
    <div class="card span-full">
        <div class="card-header">
            <h2>Tableau de bord national</h2>
            <span class="badge badge-ok">
                <?= htmlspecialchars($_SESSION['user_region'] ?? 'National') ?>
                — <?= htmlspecialchars($_SESSION['user_role'] ?? '') ?>
            </span>
        </div>
    </div>

    <!-- KPIs principaux -->
    <?php
    $kpis = $data['kpis'] ?? [];
    $kpi_items = [
        ['Demandes CCFM actives',    $kpis['ccfm_actives']    ?? 0, 'badge-info'],
        ['CCFM signés ce mois',       $kpis['ccfm_signes_mois']?? 0, 'badge-ok'],
        ['Workflows en cours',        $kpis['wf_en_cours']    ?? 0, 'badge-warn'],
        ['Litiges ouverts',           $kpis['litiges_ouverts'] ?? 0, 'badge-error'],
        ['Parcelles enregistrées',    $kpis['parcelles_total'] ?? 0, 'badge-info'],
        ['Hypothèques actives',       $kpis['hypotheques']    ?? 0, 'badge-warn'],
    ];
    foreach ($kpi_items as [$label, $val, $badge]):
    ?>
    <div class="card kpi-card">
        <div class="kpi-value"><?= number_format((int)$val) ?></div>
        <div class="kpi-label"><?= htmlspecialchars($label) ?></div>
    </div>
    <?php endforeach; ?>

    <!-- Alertes monitoring -->
    <?php if (!empty($data['alertes'])): ?>
    <div class="card span-2">
        <div class="card-header"><h3>⚠ Alertes actives</h3></div>
        <?php foreach ($data['alertes'] as $a): ?>
        <div class="alert alert-<?= $a['niveau'] === 'CRITIQUE' ? 'error' : 'warn' ?>">
            <strong><?= htmlspecialchars($a['detecteur'] ?? '') ?> :</strong>
            <?= htmlspecialchars($a['message'] ?? '') ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>

<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
.span-full { grid-column: 1 / -1; }
.span-2    { grid-column: span 2; }
.kpi-card  { text-align: center; padding: 24px; }
.kpi-value { font-size: 36px; font-weight: 900; color: var(--col-green); }
.kpi-label { font-size: 13px; margin-top: 6px; color: #6b7280; }
</style>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
