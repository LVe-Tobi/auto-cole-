<?php
$config = include __DIR__ . '/../config/config.php';
$path = $config['db']['path'];
try{
  $pdo = new PDO('sqlite:' . $path);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}catch(Exception $e){ die('DB Error: '. $e->getMessage()); }
?>