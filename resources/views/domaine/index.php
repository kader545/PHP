<?php
$title = 'Dossiers Domaine';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Dossiers Domaine</h2>
        <a href="/domaine/nouveau" class="btn btn-primary">+ Nouveau</a>
    </div>

    <form method="GET" class="filter-form">
        <input type="text" name="q" placeholder="Rechercher..."
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <select name="region" onchange="this.form.submit()">
            <option value="">Toutes régions</option>
            <?php foreach (['NIA','ZDR','MAR','TAH','AGZ','DOS','TLW','DIL'] as $r): ?>
            <option value="<?= $r ?>" <?= ($_GET['region']??'')===$r?'selected':'' ?>><?= $r ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filtrer</button>
    </form>

    <div class="table-responsive">
        <table>
            <thead><tr><th>Référence</th><th>Type</th><th>Parcelle</th><th>Demandeur</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($data['items'] ?? $data)): ?>
                <tr><td colspan="7" class="empty-state">Aucun résultat</td></tr>
            <?php else: ?>
                <?php foreach ($data['items'] ?? $data as $item): ?>
                <tr>
                    <td><?= htmlspecialchars((string)($item['reference'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['type'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['parcelle'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['demandeur'] ?? '—')) ?></td>
                    <td>
                        <?php
                        $val = htmlspecialchars((string)($item['statut'] ?? '—'));
                        $badge_class = match($item['statut'] ?? '') {
                            'OUVERT' => 'badge-info', 'EN_COURS' => 'badge-warn', 'CLOS' => 'badge-ok', 'REJETE' => 'badge-error',
                            default => 'badge-info'
                        };
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= $val ?></span>
                    </td>
                    <td><?= htmlspecialchars((string)($item['date'] ?? '—')) ?></td>
                    <td>
                        <a href="/domaine/<?= htmlspecialchars($item['id'] ?? '') ?>"
                           class="btn-icon" title="Voir">👁</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($data['total']) && $data['total'] > 20): ?>
    <div class="pagination">
        <?php for ($p=1; $p<=min(ceil($data['total']/20),10); $p++): ?>
        <a href="?page=<?= $p ?>" class="page-btn <?= ($p===((int)($_GET['page']??1)))?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
