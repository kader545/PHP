<?php
$title = 'Nouveau Nouveau Dépôt Communal';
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
        <h2>Nouveau Nouveau Dépôt Communal</h2>
        <a href="/commune" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/commune">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Nom et prénom demandeur</label>
            <input type="text" name="demandeur" required
                   value="<?= htmlspecialchars($_POST['demandeur'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Type de dépôt</label>
            <select name="type_depot" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Localité</label>
            <input type="text" name="localite" required
                   value="<?= htmlspecialchars($_POST['localite'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Lot</label>
            <input type="text" name="lot" required
                   value="<?= htmlspecialchars($_POST['lot'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="required">Parcelle</label>
            <input type="text" name="parcelle" required
                   value="<?= htmlspecialchars($_POST['parcelle'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="">Observations</label>
            <textarea name="observations" rows="3" ><?= htmlspecialchars($_POST['observations'] ?? '') ?></textarea>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/commune" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
