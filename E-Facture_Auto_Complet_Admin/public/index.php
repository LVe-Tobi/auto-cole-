<?php require_once __DIR__ . '/../src/db.php'; ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>E-Facture Auto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-light bg-light shadow-sm">
  <div class="container"><a class="navbar-brand" href="#">E-Facture Auto</a><div><a class="btn btn-primary" href="register.php">📋 Inscription</a> <a class="btn btn-outline-primary" href="login.php">🔑 Connexion</a></div></div>
</nav>
<header class="hero py-5 text-center">
  <div class="container">
    <h1 class="display-5">✨ E-Facture Auto — Pro</h1>
    <p class="lead">Gère les factures, paiements et candidats pour ton auto-école — design clair, animations légères.</p>
  </div>
</header>
<main class="container mb-5">
  <div class="row g-4">
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h5>🧾 Facturation PDF</h5><p>Factures avec IFU, logo et détails.</p></div></div>
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h5>📊 Tableau de bord</h5><p>Suivi des candidats et paiements.</p></div></div>
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h5>🔒 Validation admin</h5><p>Admin peut valider les inscriptions.</p></div></div>
  </div>
</main>
<footer class="text-center py-4">© E-Facture Auto <?= date('Y') ?></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
