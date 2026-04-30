<?php
$title = 'Nouveau Nouvel Arrêté';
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
        <h2>Nouveau Nouvel Arrêté</h2>
        <a href="/urbanisme" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/urbanisme">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Numéro arrêté</label>
            <input type="text" name="numero" required
                   value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Type</label>
            <select name="type" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Commune</label>
            <input type="text" name="commune_id" required
                   value="<?= htmlspecialchars($_POST['commune_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Date signature</label>
            <input type="date" name="date_signature" required
                   value="<?= htmlspecialchars($_POST['date_signature'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Région</label>
            <select name="region" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="">Observations</label>
            <textarea name="observations" rows="3" ><?= htmlspecialchars($_POST['observations'] ?? '') ?></textarea>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/urbanisme" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
