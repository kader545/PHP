<?php
$title = 'Nouveau Dossier Domaine';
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
        <h2>Nouveau Dossier Domaine</h2>
        <a href="/domaine" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/domaine">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Type de procédure</label>
            <select name="type" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Parcelle (NICAD ou UUID)</label>
            <input type="text" name="parcelle_id" required
                   value="<?= htmlspecialchars($_POST['parcelle_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Demandeur</label>
            <input type="text" name="demandeur" required
                   value="<?= htmlspecialchars($_POST['demandeur'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Description</label>
            <textarea name="description" rows="3" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/domaine" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
