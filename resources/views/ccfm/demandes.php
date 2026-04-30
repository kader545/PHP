<?php \$title = 'Demandes CCFM'; ?>
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h2>Demandes CCFM</h2>
        <a href="/ccfm/demandes/nouvelle" class="btn btn-primary">+ Nouvelle demande</a>
    </div>

    <!-- Filtres -->
    <form method="GET" style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap">
        <select name="etat" onchange="this.form.submit()">
            <option value="">Tous les etats</option>
            <?php foreach (['DEMANDE_RECUE','TICKET_EMIS','ORDRE_MISSION_EMIS','VISITE_EN_COURS',
                             'FICHE_CONSTAT_DEPOSEE','RAPPORT_APPRECIATION','ATTENTE_SIGNATURE_DIRECTEUR',
                             'SIGNE_DIRECTEUR','ARCHIVE','RETRAIT_EN_ATTENTE','RETIRE','REJETE'] as \$etat): ?>
            <option value="<?= \$etat ?>" <?= (\$_GET['etat'] ?? '') === \$etat ? 'selected' : '' ?>>
                <?= str_replace('_',' ',\$etat) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" placeholder="Rechercher NUS, nom..." value="<?= htmlspecialchars(\$_GET['q'] ?? '') ?>">
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>

    <!-- Tableau -->
    <table>
        <thead>
            <tr>
                <th>NUS</th><th>Demandeur</th><th>Localite</th>
                <th>Superficie (m2)</th><th>Etat</th><th>Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty(\$demandes)): ?>
            <tr><td colspan="7" style="text-align:center;color:#6b7280">Aucune demande</td></tr>
        <?php else: ?>
            <?php foreach (\$demandes as \$d): ?>
            <tr>
                <td><code><?= htmlspecialchars(\$d['nus'] ?? '—') ?></code></td>
                <td><?= htmlspecialchars(\$d['nom_prenom'] ?? '') ?></td>
                <td><?= htmlspecialchars(\$d['localite'] ?? '') ?></td>
                <td><?= number_format(\$d['superficie_m2'] ?? 0, 1) ?></td>
                <td>
                    <?php \$etat = \$d['etat'] ?? ''; ?>
                    <?php \$badge_class = in_array(\$etat, ['SIGNE_DIRECTEUR','RETIRE','ARCHIVE']) ? 'badge-ok'
                        : (in_array(\$etat, ['REJETE','VERIFICATION_AUTO_KO']) ? 'badge-err' : 'badge-info'); ?>
                    <span class="badge <?= \$badge_class ?>"><?= str_replace('_',' ',\$etat) ?></span>
                </td>
                <td><?= htmlspecialchars(substr(\$d['date_enregistrement'] ?? '',0,10)) ?></td>
                <td><a href="/ccfm/demandes/<?= htmlspecialchars(\$d['ccfm_id'] ?? '') ?>">Voir</a></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
