<?php
$title = 'Nouveau Hypothèque';
ob_start();
?>
<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <strong>Erreurs :</strong>
    <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>
<div class="card">
    <div class="card-header">
        <h2>Nouveau Hypothèque</h2>
        <a href="/banque" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/banque">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">NUS CCFM (obligatoire — CCFM Gate)</label>
            <input type="text" name="nus_ccfm" required
                   value="<?= htmlspecialchars($_POST['nus_ccfm'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Parcelle (NICAD ou UUID)</label>
            <input type="text" name="parcelle_id" required
                   value="<?= htmlspecialchars($_POST['parcelle_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Montant du prêt (FCFA)</label>
            <input type="number" name="montant_pret" required
                   value="<?= htmlspecialchars($_POST['montant_pret'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Taux d'intérêt (%)</label>
            <input type="number" name="taux_interet" required
                   value="<?= htmlspecialchars($_POST['taux_interet'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Durée (mois)</label>
            <input type="number" name="duree_mois" required
                   value="<?= htmlspecialchars($_POST['duree_mois'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Type hypothèque</label>
            <select name="type_hypotheque" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/banque" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
