<?php
/**
 * FONCIER+ — Formulaire Nouvelle demande CCFM
 */
$title = 'Nouveau Nouvelle demande CCFM';
ob_start();
?>
<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <strong>Erreurs :</strong>
    <ul><?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
    <?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h2>Nouveau Nouvelle demande CCFM</h2></div>
    <form method="POST" action="/ccfm">

        <div class="form-group">
            <label for="nom_prenom" class="required">Nom et prénom</label>
            <input type="text" id="nom_prenom" name="nom_prenom" required
                   value="<?= htmlspecialchars($_POST['nom_prenom'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="nip_passeport" class="required">NIP/Passeport</label>
            <input type="text" id="nip_passeport" name="nip_passeport" required
                   value="<?= htmlspecialchars($_POST['nip_passeport'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="date_naissance" class="required">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" required
                   value="<?= htmlspecialchars($_POST['date_naissance'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="adresse" class="required">Adresse</label>
            <input type="text" id="adresse" name="adresse" required
                   value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="telephone" class="required">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" required
                   value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="localite" class="required">Localité</label>
            <input type="text" id="localite" name="localite" required
                   value="<?= htmlspecialchars($_POST['localite'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="lot" class="required">Lot</label>
            <input type="text" id="lot" name="lot" required
                   value="<?= htmlspecialchars($_POST['lot'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="parcelle" class="required">Parcelle</label>
            <input type="text" id="parcelle" name="parcelle" required
                   value="<?= htmlspecialchars($_POST['parcelle'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="superficie_m2" class="required">Superficie m²</label>
            <input type="number" id="superficie_m2" name="superficie_m2" required
                   value="<?= htmlspecialchars($_POST['superficie_m2'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="mode_paiement" class="required">Mode de paiement</label>
            <select id="mode_paiement" name="mode_paiement" required>
                <option value="">-- Choisir --</option>
            </select>
        </div>
        <div class="form-group">
            <label for="reference_paiement" class="required">Référence paiement</label>
            <input type="text" id="reference_paiement" name="reference_paiement" required
                   value="<?= htmlspecialchars($_POST['reference_paiement'] ?? '') ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/ccfm" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
