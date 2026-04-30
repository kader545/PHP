<?php
$title = 'Vérifier un CCFM — FONCIER+';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Vérifier un certificat CCFM — FONCIER+</title>
    <link rel="stylesheet" href="/css/foncier.css">
    <style>
        body { background: var(--col-sand); }
        .verify-container {
            max-width: 600px; margin: 60px auto; padding: 0 20px;
        }
        .verify-box {
            background: #fff; border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
            overflow: hidden;
        }
        .verify-header {
            background: var(--col-green); color: #fff;
            padding: 28px; text-align: center;
        }
        .verify-header h1 { font-size: 1.8rem; margin: 0; letter-spacing: 2px; }
        .verify-header p  { opacity: .8; margin: 6px 0 0; font-size: 13px; }
        .verify-body { padding: 32px; }
        .input-row { display: flex; gap: 10px; }
        .input-row input { flex: 1; }
        #verify-result { margin-top: 20px; }
        .result-card {
            padding: 20px; border-radius: 6px; border-left: 4px solid;
        }
        .result-valid   { background:#ECFDF5; border-color:#16A34A; }
        .result-invalid { background:#FEE2E2; border-color:var(--col-red); }
        .result-card h3 { margin: 0 0 12px; font-size: 15px; }
        .result-card table { width: 100%; }
        .result-card th { text-align:left; padding: 4px 8px 4px 0; font-size: 13px; width: 140px; }
        .result-card td { padding: 4px 0; font-size: 13px; }
        .flag { display:grid; grid-template-columns:1fr 1fr 1fr; height:5px; margin-bottom:20px; }
        .f1{background:#EA580C}.f2{background:#fff;border:1px solid #e5e7eb}.f3{background:#16A34A}
        .back-link { text-align:center; margin-top:20px; font-size:13px; }
        .back-link a { color: var(--col-green); }
    </style>
</head>
<body>
<div class="verify-container">
    <div class="verify-box">
        <div class="verify-header">
            <div class="flag"><div class="f1"></div><div class="f2"></div><div class="f3"></div></div>
            <h1>FONCIER+</h1>
            <p>Vérification publique de certificat CCFM<br>République du Niger — DNCD</p>
        </div>
        <div class="verify-body">
            <p style="font-size:13px;color:#6b7280;margin-bottom:20px;text-align:center">
                Entrez le numéro NUS figurant sur votre certificat CCFM<br>
                <small>Format : NUS-AAAA-NNNNN (ex: NUS-2025-00042)</small>
            </p>
            <form id="verify-form">
                <div class="input-row">
                    <input type="text" id="nus-input" name="nus"
                           placeholder="NUS-2025-00042"
                           pattern="NUS-\d{4}-\d{5}"
                           style="text-transform:uppercase;letter-spacing:2px;font-family:monospace">
                    <button type="submit" class="btn btn-primary">Vérifier</button>
                </div>
            </form>
            <div id="verify-result"></div>
            <div class="back-link">
                <a href="/auth/login">Connexion espace agent →</a>
            </div>
        </div>
    </div>
</div>
<script src="/js/foncier.js"></script>
</body>
</html>
