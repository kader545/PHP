<?php
$title = 'Nouveau Nouvelle Géométrie BGU';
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
        <h2>Nouveau Nouvelle Géométrie BGU</h2>
        <a href="/bgu" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/bgu">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Parcelle (UUID)</label>
            <input type="text" name="parcelle_id" required
                   value="<?= htmlspecialchars($_POST['parcelle_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Géométrie WKT (WGS84)</label>
            <textarea name="geom_wkt" rows="3" required><?= htmlspecialchars($_POST['geom_wkt'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label class="required">Superficie (m²)</label>
            <input type="number" name="superficie_m2" required
                   value="<?= htmlspecialchars($_POST['superficie_m2'] ?? '') ?>">
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/bgu" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
