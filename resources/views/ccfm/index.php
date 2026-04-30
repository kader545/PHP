<?php
/**
 * FONCIER+ — Vue liste Demandes CCFM
 * Module : ccfm
 */
$title = 'Demandes CCFM';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Demandes CCFM</h2>
        <a href="/ccfm/nouveau" class="btn btn-primary">+ Nouveau</a>
    </div>

    <!-- Filtres -->
    <form method="GET" class="filter-form">
        <input type="text" name="q" placeholder="Rechercher..."
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <input type="text" name="region" placeholder="Région..."
               value="<?= htmlspecialchars($_GET['region'] ?? '') ?>">
        <button type="submit" class="btn btn-secondary">Filtrer</button>
        <a href="/ccfm" class="btn btn-outline">Réinitialiser</a>
    </form>

    <!-- Tableau -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NUS</th><th>Demandeur</th><th>Localité</th><th>Superficie m²</th><th>État</th><th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="<?= count(['NUS', 'Demandeur', 'Localité', 'Superficie m²', 'État', 'Date']) + 1 ?>"
                        class="empty-state">
                        Aucun résultat
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($data as $item): ?>
                <tr>
                    <?php foreach (['nus', 'demandeur', 'localité', 'superficie_m²', 'état', 'date'] as $key): ?>
                        <td><?= htmlspecialchars((string)($item[$key] ?? '—')) ?></td>
                    <?php endforeach; ?>
                    <td class="actions">
                        <a href="/ccfm/<?= htmlspecialchars($item['id'] ?? '') ?>"
                           class="btn-icon" title="Voir">👁</a>
                        <a href="/ccfm/<?= htmlspecialchars($item['id'] ?? '') ?>/modifier"
                           class="btn-icon" title="Modifier">✏️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (!empty($data['total']) && $data['total'] > 20): ?>
    <div class="pagination">
        <?php
        $page  = (int)($_GET['page'] ?? 1);
        $total = (int)($data['total'] ?? 0);
        $pages = (int)ceil($total / 20);
        for ($p = 1; $p <= min($pages, 10); $p++):
        ?>
        <a href="?page=<?= $p ?>&q=<?= urlencode($_GET['q'] ?? '') ?>"
           class="page-btn <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
