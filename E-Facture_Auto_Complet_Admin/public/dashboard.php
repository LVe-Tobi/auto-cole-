<?php require_once __DIR__ . '/../src/functions.php'; session_start(); if(!isset($_SESSION['school_id'])){ header('Location: login.php'); exit; } $school = getSchool($_SESSION['school_id']); $candidates = getCandidatesBySchool($school['id']); ?>
<!doctype html><html lang="fr"><head><meta charset='utf-8'><meta name='viewport' content="width=device-width,initial-scale=1"><title>Dashboard - <?=htmlspecialchars($school['name'])?></title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'><link href='assets/css/style.css' rel='stylesheet'></head><body>
<nav class="navbar navbar-expand bg-white shadow-sm"><div class="container"><a class="navbar-brand" href="dashboard.php"><?php if(!empty($school['logo'])): ?><img src="<?=htmlspecialchars($school['logo'])?>" style="height:36px;margin-right:10px" alt="logo"><?php endif; ?> <?=htmlspecialchars($school['name'])?></a><div><a class="btn btn-outline-primary me-2" href="info.php">📄 Mes informations</a><a class="btn btn-outline-secondary me-2" href="change_password.php">🔒 Mot de passe</a><a class="btn btn-primary" href="logout.php">Se déconnecter</a></div></div></nav>
<main class="container py-4">
  <div class="row">
    <div class="col-md-4">
      <div class="card p-3 mb-3 shadow-sm">
        <h5>Statistiques</h5>
        <p>Candidats: <?=count($candidates)?></p>
        <?php $total = 0; foreach($candidates as $c){ $total += $c['total_fee']; } ?>
        <p>Frais total: <?=number_format($total,2)?> FCFA</p>
      </div>
      <div class="card p-3 shadow-sm">
        <h5>Actions</h5>
        <a class="btn btn-primary w-100 mb-2" href="candidate_add.php">➕ Ajouter un candidat</a>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card p-3 shadow-sm">
        <h5>Liste des candidats</h5>
        <table class="table"><thead><tr><th>Nom</th><th>Type</th><th>Total</th><th>Payé</th><th>Restant</th><th>Actions</th></tr></thead><tbody>
        <?php foreach($candidates as $c): $paid = getTotalPaidByCandidate($c['id']); $remaining = max(0,$c['total_fee'] - $paid); ?>
        <tr><td><?=htmlspecialchars($c['firstname'].' '.$c['lastname'])?></td><td><?=htmlspecialchars($c['type_permis'])?></td><td><?=number_format($c['total_fee'],2)?> FCFA</td><td><?=number_format($paid,2)?> FCFA</td><td><?=number_format($remaining,2)?> FCFA</td><td><a class="btn btn-sm btn-outline-primary" href="invoice_create.php?candidate=<?=$c['id']?>">🧾</a> <a class="btn btn-sm btn-outline-secondary" href="candidate_edit.php?id=<?=$c['id']?>">✏️</a> <a class="btn btn-sm btn-outline-danger" href="candidate_delete.php?id=<?=$c['id']?>" onclick="return confirm('Supprimer ?')">🗑️</a></td></tr>
        <?php endforeach; ?>
        </tbody></table>
      </div>
    </div>
  </div>
</main>
</body></html>
