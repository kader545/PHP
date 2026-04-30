<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur 500 — FONCIER+</title>
    <style>
        body{font-family:'Times New Roman',serif;background:#F5EFE0;
             display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
        .box{background:white;padding:48px;border-radius:8px;text-align:center;
              box-shadow:0 4px 20px rgba(0,0,0,.1);max-width:480px;width:90vw}
        h1{font-size:72px;margin:0;color:#3C4F33}
        h2{color:#B8220E;margin:8px 0 16px}
        p{color:#6b7280;line-height:1.6}
        a{background:#3C4F33;color:white;padding:10px 24px;border-radius:4px;
           text-decoration:none;display:inline-block;margin-top:20px;font-weight:700}
    </style>
</head>
<body>
<div class="box">
    <h1>500</h1>
    <h2>Erreur serveur</h2>
    <p>Une erreur interne s'est produite. L'équipe technique a été notifiée.</p>
    <?php if (!empty($debug) && isset($message)): ?>
    <p style="color:#B8220E;font-size:13px;background:#FEE2E2;padding:10px;border-radius:4px">
        <?= htmlspecialchars($message) ?>
    </p>
    <?php endif; ?>
    <a href="/">← Retour à l'accueil</a>
</div>
</body>
</html>
