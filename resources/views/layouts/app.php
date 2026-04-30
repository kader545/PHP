<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FONCIER+ — Plateforme Nationale de Gestion Fonciere du Niger">
    <title><?= htmlspecialchars($title ?? 'FONCIER+') ?> — FONCIER+</title>
    <!-- Palette Niger : COL_GREEN #3C4F33 COL_SAND #F5EFE0 COL_RED #B8220E -->
    <style>
        :root {
            --col-green: #3C4F33; --col-red: #B8220E; --col-sand: #F5EFE0;
            --col-amber: #C8861A; --col-ink: #1a1a1a; --col-teal: #0F766E;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Times New Roman', Georgia, serif; background: var(--col-sand); color: var(--col-ink); }
        .header {
            background: var(--col-green); color: white; padding: 0;
            display: grid; grid-template-columns: 1fr 1fr 1fr;
        }
        .header-flag { height: 6px; }
        .flag-orange { background: #EA580C; } .flag-white { background: white; } .flag-green { background: #16A34A; }
        .header-content { background: var(--col-green); color: white; padding: 12px 24px; display:flex; justify-content:space-between; align-items:center; grid-column: 1/-1; }
        .brand { font-size: 1.4rem; font-weight: bold; letter-spacing: 2px; }
        .brand span { font-size: 0.8rem; display: block; opacity: 0.8; }
        nav { background: #2a3d22; padding: 0 24px; }
        nav a { color: rgba(255,255,255,0.85); text-decoration: none; padding: 10px 16px; display: inline-block; font-size: 0.9rem; }
        nav a:hover, nav a.active { background: rgba(255,255,255,0.1); color: white; }
        .container { max-width: 1280px; margin: 0 auto; padding: 24px; }
        .card { background: white; border: 1px solid #d1d5db; border-radius: 4px; padding: 20px; margin-bottom: 16px; }
        .card-header { border-bottom: 2px solid var(--col-green); padding-bottom: 10px; margin-bottom: 16px; }
        .card-header h2 { color: var(--col-green); font-size: 1.1rem; }
        .badge { padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; }
        .badge-ok { background: #ECFDF5; color: #065F46; } .badge-warn { background: #FEF3C7; color: #92400E; }
        .badge-err { background: #FEE2E2; color: #991B1B; } .badge-info { background: #EFF6FF; color: #1E40AF; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th { background: var(--col-green); color: white; padding: 8px 12px; text-align: left; }
        td { padding: 7px 12px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background: #f9fafb; }
        .btn { padding: 8px 18px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9rem; }
        .btn-primary { background: var(--col-green); color: white; }
        .btn-primary:hover { background: #2a3d22; }
        .btn-danger { background: var(--col-red); color: white; }
        .alert { padding: 12px 16px; border-radius: 3px; margin-bottom: 16px; }
        .alert-success { background: #ECFDF5; border-left: 4px solid #16A34A; color: #065F46; }
        .alert-error { background: #FEE2E2; border-left: 4px solid var(--col-red); color: #991B1B; }
        .alert-ccfm { background: #FEF3C7; border-left: 4px solid var(--col-amber); color: #92400E; font-weight: bold; }
        form label { display: block; font-weight: bold; margin-bottom: 4px; font-size: 0.9rem; }
        form input, form select, form textarea {
            width: 100%; padding: 8px 12px; border: 1px solid #d1d5db;
            border-radius: 3px; font-size: 0.9rem; margin-bottom: 14px;
        }
        form input:focus, form select:focus { outline: none; border-color: var(--col-green); }
        .required::after { content: ' *'; color: var(--col-red); }
        .footer { background: var(--col-green); color: rgba(255,255,255,0.8); text-align: center; padding: 16px; font-size: 0.85rem; margin-top: 40px; }
    </style>
</head>
<body>
<header class="header">
    <div class="header-flag flag-orange"></div>
    <div class="header-flag flag-white"></div>
    <div class="header-flag flag-green"></div>
    <div class="header-content">
        <div class="brand">
            FONCIER+
            <span>Republique du Niger — DNCD — Ministere de l'Urbanisme</span>
        </div>
        <?php if (!empty($_SESSION['user_name'])): ?>
        <div>
            <span style="font-size:0.85rem;opacity:0.8"><?= htmlspecialchars($_SESSION['user_name']) ?> (<?= htmlspecialchars($_SESSION['user_role'] ?? '') ?>)</span>
            &nbsp;
            <form method="POST" action="/auth/logout" style="display:inline">
                <button class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3)">Deconnexion</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</header>
<nav>
    <a href="/dashboard">Tableau de bord</a>
    <a href="/commune">Commune</a>
    <a href="/urbanisme">Urbanisme</a>
    <a href="/ccfm/demandes">CCFM</a>
    <a href="/cadastre">Cadastre</a>
    <a href="/notaire">Notaire</a>
    <a href="/banque">Banque</a>
    <a href="/justice">Justice</a>
    <a href="/domaine">Domaine</a>
    <a href="/annf">ANNF</a>
</nav>
<div class="container">
    <?php if (!empty($flash_success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash_success) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash_error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($flash_error) ?></div>
    <?php endif; ?>
    <?php include __DIR__ . '/../' . ($content ?? '_empty') . '.php'; ?>
</div>
<footer class="footer">
    FONCIER+ v1.0.9 — Direction Nationale du Cadastre et du Domaine — Republique du Niger
</footer>
</body>
</html>
