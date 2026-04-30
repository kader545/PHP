<?php
$title = 'Fiche de Constat Terrain — CCFM';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Fiche de Constat Terrain</h2>
        <div>
            <span class="badge badge-info">
                NUS : <?= htmlspecialchars($demande['nus'] ?? '—') ?>
            </span>
        </div>
    </div>

    <!-- Récapitulatif demande -->
    <div class="info-panel">
        <table class="detail-table">
            <tr><th>Demandeur</th><td><?= htmlspecialchars($demande['nom_prenom'] ?? '') ?></td></tr>
            <tr><th>Localité</th><td><?= htmlspecialchars($demande['localite'] ?? '') ?></td>
                <th>Lot</th><td><?= htmlspecialchars($demande['lot'] ?? '') ?></td></tr>
            <tr><th>Parcelle</th><td><?= htmlspecialchars($demande['parcelle'] ?? '') ?></td>
                <th>Superficie déclarée</th>
                <td><?= number_format((float)($demande['superficie_m2'] ?? 0), 1) ?> m²</td></tr>
        </table>
    </div>

    <!-- Formulaire de constat -->
    <form id="form-constat" method="POST"
          action="/ccfm/demandes/<?= htmlspecialchars($demande['ccfm_id'] ?? '') ?>/fiche-constat">

        <h3>Mesures terrain</h3>
        <div class="form-grid">
            <div class="form-group">
                <label class="required">Superficie mesurée (m²)</label>
                <input type="number" name="superficie_mesuree_m2" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label class="required">GPS Latitude parcelle</label>
                <input type="number" name="gps_mesure_latitude" step="0.000001"
                       min="-90" max="90" required placeholder="Ex: 13.5133">
            </div>
            <div class="form-group">
                <label class="required">GPS Longitude parcelle</label>
                <input type="number" name="gps_mesure_longitude" step="0.000001"
                       min="-180" max="180" required placeholder="Ex: 2.1131">
            </div>
        </div>

        <h3>Vérifications terrain</h3>
        <div class="form-grid">
            <div class="form-group">
                <label class="required">Concordance GPS</label>
                <select name="concordance_gps" required>
                    <option value="">-- Choisir --</option>
                    <option value="1">OUI — Coordonnées concordantes</option>
                    <option value="0">NON — Écart significatif</option>
                </select>
            </div>
            <div class="form-group">
                <label class="required">JO publié</label>
                <select name="jo_publie" required>
                    <option value="">-- Choisir --</option>
                    <option value="1">OUI</option>
                    <option value="0">NON</option>
                </select>
            </div>
            <div class="form-group">
                <label>Numéro arrêté</label>
                <input type="text" name="arrete_numero" placeholder="Ex: ARR-2025-0042">
            </div>
            <div class="form-group">
                <label>Numéro titre foncier</label>
                <input type="text" name="titre_foncier_numero">
            </div>
            <div class="form-group">
                <label class="required">Titre authentique</label>
                <select name="titre_authentique" required>
                    <option value="">-- Choisir --</option>
                    <option value="1">OUI</option>
                    <option value="0">NON</option>
                </select>
            </div>
        </div>

        <h3>Décision</h3>
        <div class="form-grid">
            <div class="form-group">
                <label class="required">Décision terrain</label>
                <select name="decision" id="decision" required
                        onchange="toggleMotif(this.value)">
                    <option value="">-- Choisir --</option>
                    <option value="AUTORISATION">✅ AUTORISATION — Parcelle conforme</option>
                    <option value="REFUS">❌ REFUS — Parcelle non conforme</option>
                </select>
            </div>
        </div>

        <div id="motif-refus" style="display:none">
            <div class="alert alert-error">
                <strong>Motif de refus obligatoire</strong>
            </div>
            <div class="form-group">
                <label class="required">Motif détaillé du refus</label>
                <textarea name="motif_refus" rows="4"
                    placeholder="Décrire précisément le motif de refus..."></textarea>
            </div>
        </div>

        <div class="form-group">
            <label>Observations complémentaires</label>
            <textarea name="observations" rows="3"
                placeholder="Notes du topographe..."></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Déposer la fiche de constat</button>
            <a href="/ccfm/demandes/<?= htmlspecialchars($demande['ccfm_id'] ?? '') ?>"
               class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<script>
function toggleMotif(val) {
    const div = document.getElementById('motif-refus');
    const ta  = div.querySelector('textarea');
    div.style.display = val === 'REFUS' ? 'block' : 'none';
    ta.required = val === 'REFUS';
}

// Envoi AJAX
document.getElementById('form-constat').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const data = Object.fromEntries(new FormData(form));
    const ccfmId = <?= json_encode($demande['ccfm_id'] ?? '') ?>;

    try {
        const resp = await fetch('/api/ccfm/' + ccfmId + '/fiche-constat', {
            method: 'POST',
            headers: {'Content-Type': 'application/json',
                      'X-Requested-With': 'XMLHttpRequest'},
            body: JSON.stringify(data),
        });
        const result = await resp.json();
        if (resp.ok) {
            window.location.href = '/ccfm/demandes/' + ccfmId;
        } else {
            alert('Erreur : ' + (result.error || result.errors?.join('\n') || 'Erreur inconnue'));
        }
    } catch (err) {
        alert('Erreur réseau : ' + err.message);
    }
});
</script>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
