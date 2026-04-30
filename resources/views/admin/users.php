<?php
$title = 'Gestion des utilisateurs';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Utilisateurs — 29 rôles RBAC</h2>
        <a href="/admin/users/nouveau" class="btn btn-primary">+ Nouvel utilisateur</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead><tr>
                <th>Email</th><th>Nom</th><th>Rôle</th>
                <th>Région</th><th>Statut</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($data['items'] ?? [] as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($user['nom_prenom'] ?? '') ?></td>
                <td><span class="badge badge-info"><?= htmlspecialchars($user['role'] ?? '') ?></span></td>
                <td><?= htmlspecialchars($user['region'] ?? 'National') ?></td>
                <td>
                    <span class="badge <?= ($user['actif'] ?? false) ? 'badge-ok' : 'badge-error' ?>">
                        <?= ($user['actif'] ?? false) ? 'Actif' : 'Inactif' ?>
                    </span>
                </td>
                <td><a href="/admin/users/<?= htmlspecialchars($user['id'] ?? '') ?>" class="btn-icon">👁</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
