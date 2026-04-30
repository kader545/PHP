<?php
$title = 'Dashboard CCFM';
ob_start();
$s = $stats ?? [];
?>
<div class="dashboard-grid">

    <div class="card span-full">
        <div class="card-header">
            <h2>Tableau de bord CCFM</h2>
            <span class="badge badge-ok">
                <?= htmlspecialchars($_SESSION['user_region'] ?? 'National') ?>
            </span>
        </div>
    </div>

    <?php foreach ([
        ['Demandes reçues',         $s['total_demandes']          ?? 0, 'badge-info'],
        ['En cours de traitement',  $s['en_cours']                ?? 0, 'badge-warn'],
        ['Certificats signés',      $s['signes_directeur']        ?? 0, 'badge-ok'],
        ['Retirés ce mois',         $s['retires_mois']            ?? 0, 'badge-ok'],
        ['Rejets',                  $s['rejetes']                 ?? 0, 'badge-error'],
        ['Visites planifiées',      $s['visites_planifiees']      ?? 0, 'badge-info'],
    ] as [$label, $val, $badge]): ?>
    <div class="card kpi-card">
        <div class="kpi-value"><?= number_format((int)$val) ?></div>
        <div class="kpi-label"><?= $label ?></div>
        <span class="badge <?= $badge ?>" style="margin-top:8px">
            <?= $badge === 'badge-ok' ? '✓ OK' : ($badge === 'badge-error' ? '✗' : '→') ?>
        </span>
    </div>
    <?php endforeach; ?>

    <!-- États du workflow -->
    <div class="card" style="grid-column:1/-1">
        <div class="card-header"><h3>Répartition par état du workflow</h3></div>
        <?php
        $etats = [
            'DEMANDE_RECUE'                => [$s['demande_recue']        ?? 0, 'badge-info'],
            'TICKET_EMIS'                  => [$s['ticket_emis']          ?? 0, 'badge-info'],
            'ORDRE_MISSION_EMIS'           => [$s['ordre_mission']        ?? 0, 'badge-warn'],
            'VISITE_EN_COURS'              => [$s['visite_en_cours']      ?? 0, 'badge-warn'],
            'FICHE_CONSTAT_DEPOSEE'        => [$s['fiche_deposee']        ?? 0, 'badge-warn'],
            'ATTENTE_SIGNATURE_DIRECTEUR'  => [$s['attente_signature']    ?? 0, 'badge-warn'],
            'SIGNE_DIRECTEUR'              => [$s['signe_directeur']      ?? 0, 'badge-ok'],
            'ARCHIVE'                      => [$s['archive']              ?? 0, 'badge-ok'],
            'REJETE'                       => [$s['rejete']               ?? 0, 'badge-error'],
            'VERIFICATION_AUTO_KO'         => [$s['verification_ko']      ?? 0, 'badge-error'],
        ];
        ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:8px;padding:16px">
            <?php foreach ($etats as $etat => [$n, $badge]): ?>
            <div style="background:var(--col-lgray);border-radius:6px;padding:10px">
                <div style="font-size:18px;font-weight:900;color:var(--col-green)">
                    <?= number_format($n) ?>
                </div>
                <div style="font-size:11px;margin-top:4px">
                    <span class="badge <?= $badge ?>"><?= str_replace('_',' ',$etat) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="card">
        <div class="card-header"><h3>Actions rapides</h3></div>
        <div style="padding:16px;display:flex;flex-direction:column;gap:8px">
            <a href="/ccfm/demandes/nouveau" class="btn btn-primary">+ Nouvelle demande</a>
            <a href="/ccfm/demandes?etat=ORDRE_MISSION_EMIS" class="btn btn-secondary">
                Mes ordres de mission
            </a>
            <a href="/ccfm/demandes?etat=ATTENTE_SIGNATURE_DIRECTEUR" class="btn btn-outline">
                En attente de signature
            </a>
            <a href="/ccfm/verifier" class="btn btn-outline">Vérifier un NUS</a>
        </div>
    </div>

</div>
<style>
.dashboard-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.kpi-card{text-align:center;padding:24px}
.kpi-value{font-size:36px;font-weight:900;color:var(--col-green)}
.kpi-label{font-size:13px;margin-top:6px;color:#6b7280}
.span-full{grid-column:1/-1}
@media(max-width:768px){.dashboard-grid{grid-template-columns:1fr 1fr}}
</style>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
