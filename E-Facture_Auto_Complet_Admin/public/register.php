<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name']); $email = trim($_POST['email']); $phone = trim($_POST['phone']);
  if(getSchoolByEmail($email)){ $error='Cet email est déjà utilisé.'; }
  else {
    $logo_name = null;
    if(isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK){
      $uploaddir = __DIR__ . '/uploads/logos/';
      if(!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
      $f = $_FILES['logo'];
      $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
      $allowed = array('png','jpg','jpeg');
      if(!in_array($ext, $allowed)){ $error='Format de logo non autorisé.'; }
      elseif($f['size'] > 2 * 1024 * 1024){ $error='Logo trop volumineux (max 2MB).'; }
      else {
        $newname = 'logo_'.bin2hex(random_bytes(6)).'.'.$ext;
        move_uploaded_file($f['tmp_name'], $uploaddir.$newname);
        $logo_name = 'uploads/logos/'.$newname;
      }
    }
    if(!$error){
      $pwHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO schools (name,email,phone,password_hash,plan,status,logo) VALUES (?,?,?,?, 'basic','pending',?)");
      $stmt->execute(array($name,$email,$phone,$pwHash,$logo_name));
      header('Location: register_success.php'); exit;
    }
  }
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Inscription</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body><div class="container narrow py-4"><h2>📋 Inscrire mon auto-école</h2><?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?><form method="post" enctype="multipart/form-data" class="card p-3"><input class="form-control mb-2" name="name" placeholder="Nom de l'auto-école" required><input class="form-control mb-2" name="email" type="email" placeholder="Email" required><input class="form-control mb-2" name="phone" placeholder="Téléphone"><label class="form-label">Logo (facultatif)</label><input class="form-control mb-2" type="file" name="logo" accept="image/png,image/jpeg"><input class="form-control mb-2" name="password" type="password" placeholder="Mot de passe" required><div class="d-flex gap-2"><button class="btn btn-primary">S'inscrire</button><a class="btn btn-outline-secondary" href="index.php">Annuler</a></div></form></div></body></html>
