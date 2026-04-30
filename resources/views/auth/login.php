<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion — FONCIER+</title>
    <style>
        :root { --green: #3C4F33; --red: #B8220E; --sand: #F5EFE0; }
        body { font-family: Georgia, serif; background: var(--sand); display:flex; min-height:100vh; align-items:center; justify-content:center; }
        .login-box { background: white; padding: 40px; border-radius: 4px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 420px; max-width: 95vw; }
        .flag { display:grid; grid-template-columns:1fr 1fr 1fr; height:6px; margin-bottom:24px; border-radius:2px; overflow:hidden; }
        .f1{background:#EA580C}.f2{background:white;border:1px solid #e5e7eb}.f3{background:#16A34A}
        h1 { color: var(--green); font-size: 2rem; text-align: center; margin-bottom: 4px; }
        .subtitle { text-align:center; color: #6b7280; font-size:0.85rem; margin-bottom:28px; }
        label { display:block; font-weight:bold; margin-bottom:4px; font-size:0.9rem; color:#374151; }
        input { width:100%; padding:10px 14px; border:1px solid #d1d5db; border-radius:3px; font-size:1rem; margin-bottom:16px; }
        input:focus { outline:none; border-color:var(--green); box-shadow: 0 0 0 3px rgba(60,79,51,0.1); }
        button { width:100%; padding:12px; background:var(--green); color:white; border:none; border-radius:3px; font-size:1rem; cursor:pointer; font-weight:bold; }
        button:hover { background:#2a3d22; }
        .error { background:#FEE2E2; color:#991B1B; border-left:4px solid var(--red); padding:10px 14px; border-radius:3px; margin-bottom:16px; font-size:0.9rem; }
        .help { text-align:center; margin-top:20px; font-size:0.8rem; color:#6b7280; }
        .public-link { text-align:center; margin-top:12px; }
        .public-link a { color:var(--green); font-size:0.85rem; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="flag"><div class="f1"></div><div class="f2"></div><div class="f3"></div></div>
    <h1>FONCIER+</h1>
    <div class="subtitle">Republique du Niger — DNCD<br>Ministere de l'Urbanisme et de l'Habitat</div>

    <?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/auth/login">
        <label for="email">Adresse email institutionnelle</label>
        <input type="email" id="email" name="email" required
               placeholder="nom@foncier.gov.ne"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required
               placeholder="Votre mot de passe">

        <button type="submit">Se connecter</button>
    </form>

    <div class="help">Apres 5 tentatives erronees, le compte est bloque 5 minutes.</div>
    <div class="public-link">
        <a href="/ccfm/verifier">Verifier un certificat CCFM sans compte &rarr;</a>
    </div>
</div>
</body>
</html>
