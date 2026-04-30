<?php
$title = 'Nouveau Nouvelle Parcelle';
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
        <h2>Nouveau Nouvelle Parcelle</h2>
        <a href="/cadastre" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/cadastre">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Commune</label>
            <input type="text" name="commune_id" required
                   value="<?= htmlspecialchars($_POST['commune_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Lot</label>
            <input type="text" name="lot" required
                   value="<?= htmlspecialchars($_POST['lot'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Numéro parcelle</label>
            <input type="text" name="numero" required
                   value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="">Section</label>
            <input type="text" name="section" 
                   value="<?= htmlspecialchars($_POST['section'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Superficie déclarée (m²)</label>
            <input type="number" name="superficie_m2" required
                   value="<?= htmlspecialchars($_POST['superficie_m2'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Région</label>
            <select name="region" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/cadastre" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
