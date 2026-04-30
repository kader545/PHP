<?php
$title = 'Nouveau Litige Foncier';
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
        <h2>Nouveau Litige Foncier</h2>
        <a href="/justice" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/justice">
            <div class="form-grid">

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
            <label class="required">Défendeur</label>
            <input type="text" name="defendeur" required
                   value="<?= htmlspecialchars($_POST['defendeur'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Motif du litige</label>
            <textarea name="motif" rows="3" required><?= htmlspecialchars($_POST['motif'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label class="required">Base juridique</label>
            <input type="text" name="base_juridique" required
                   value="<?= htmlspecialchars($_POST['base_juridique'] ?? '') ?>">
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/justice" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
