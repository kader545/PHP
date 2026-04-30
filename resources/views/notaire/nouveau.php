<?php
$title = 'Nouveau Acte Notarié';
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
        <h2>Nouveau Acte Notarié</h2>
        <a href="/notaire" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/notaire">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Type d'acte</label>
            <select name="type_acte" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">NUS CCFM (obligatoire)</label>
            <input type="text" name="nus_ccfm" required
                   value="<?= htmlspecialchars($_POST['nus_ccfm'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Parcelle (NICAD ou UUID)</label>
            <input type="text" name="parcelle_id" required
                   value="<?= htmlspecialchars($_POST['parcelle_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Vendeur / Donateur</label>
            <input type="text" name="partie_a" required
                   value="<?= htmlspecialchars($_POST['partie_a'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Acheteur / Bénéficiaire</label>
            <input type="text" name="partie_b" required
                   value="<?= htmlspecialchars($_POST['partie_b'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="">Montant (FCFA)</label>
            <input type="number" name="montant_fcfa" 
                   value="<?= htmlspecialchars($_POST['montant_fcfa'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="">Observations</label>
            <textarea name="observations" rows="3" ><?= htmlspecialchars($_POST['observations'] ?? '') ?></textarea>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/notaire" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
