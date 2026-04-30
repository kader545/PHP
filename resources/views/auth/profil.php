<?php
$title = 'Mon profil — FONCIER+';
ob_start();
?>
<div class="card" style="max-width:600px;margin:0 auto">
    <div class="card-header"><h2>Mon profil</h2></div>
    <div class="card-body">
        <table class="detail-table">
            <tr><th>Email</th><td><?= htmlspecialchars($user['email'] ?? '—') ?></td></tr>
            <tr><th>Nom</th><td><?= htmlspecialchars($user['nom_prenom'] ?? '—') ?></td></tr>
            <tr><th>Rôle</th><td>
                <span class="badge badge-ok"><?= htmlspecialchars($user['role'] ?? '—') ?></span>
            </td></tr>
            <tr><th>Région</th><td><?= htmlspecialchars($user['region'] ?? 'National') ?></td></tr>
            <tr><th>Entité</th><td><?= htmlspecialchars($user['entite_id'] ?? '—') ?></td></tr>
            <tr><th>Statut</th><td>
                <span class="badge badge-ok">Actif</span>
            </td></tr>
        </table>
        <div class="form-actions" style="margin-top:20px">
            <a href="/dashboard" class="btn btn-outline">← Tableau de bord</a>
            <form method="POST" action="/auth/logout" style="display:inline">
                <button type="submit" class="btn btn-danger">Déconnexion</button>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
