<?php
$title = 'Archives Nationales (ANNF)';
ob_start();
?>
<div class="card">
    <div class="card-header">
        <h2>Archives Nationales (ANNF)</h2>
        <a href="/annf/nouveau" class="btn btn-primary">+ Nouveau</a>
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
            <thead><tr><th>IDA</th><th>Type archive</th><th>Module source</th><th>Date archivage</th><th>Hash SHA-256 (extrait)</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($data['items'] ?? $data)): ?>
                <tr><td colspan="6" class="empty-state">Aucun résultat</td></tr>
            <?php else: ?>
                <?php foreach ($data['items'] ?? $data as $item): ?>
                <tr>
                    <td><?= htmlspecialchars((string)($item['ida'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['type_archive'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['module_source'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['date_archivage'] ?? '—')) ?></td>
                    <td><?= htmlspecialchars((string)($item['hash_sha-256_extrait'] ?? '—')) ?></td>
                    <td>
                        <a href="/annf/<?= htmlspecialchars($item['id'] ?? '') ?>"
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
