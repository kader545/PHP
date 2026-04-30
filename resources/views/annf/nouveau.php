<?php
$title = 'Nouveau Archiver un Document';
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
        <h2>Nouveau Archiver un Document</h2>
        <a href="/annf" class="btn btn-outline">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/annf">
            <div class="form-grid">

        <div class="form-group">
            <label class="required">Type archive</label>
            <select name="type_archive" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Module source</label>
            <select name="module_source" required>
                <option value="">— Choisir —</option>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Document ID</label>
            <input type="text" name="document_id" required
                   value="<?= htmlspecialchars($_POST['document_id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="">Observations</label>
            <textarea name="observations" rows="3" ><?= htmlspecialchars($_POST['observations'] ?? '') ?></textarea>
        </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/annf" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
