<?php
require_once __DIR__ . '/db.php';

// --- Admin helpers ---
function adminCount(){ global $pdo; $stmt = $pdo->query("SELECT COUNT(*) as c FROM admins"); $r = $stmt->fetch(); return (int)$r['c']; }
function createAdmin($username,$email,$password,$role='admin'){ global $pdo; $hash = password_hash($password, PASSWORD_DEFAULT); $stmt = $pdo->prepare("INSERT INTO admins (username,email,password_hash,role) VALUES (?,?,?,?)"); return $stmt->execute([$username,$email,$hash,$role]); }
function getAdminByEmailOrUsername($id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? OR username = ? LIMIT 1"); $stmt->execute([$id,$id]); return $stmt->fetch(); }
function getAllAdmins(){ global $pdo; $stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC"); return $stmt->fetchAll(); }

// --- Schools ---
function getSchoolByEmail($email){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM schools WHERE email = ?"); $stmt->execute([$email]); return $stmt->fetch(); }
function getSchool($id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM schools WHERE id = ?"); $stmt->execute([$id]); return $stmt->fetch(); }
function createSchool($name,$email,$phone,$password_hash,$logo=null){ global $pdo; $stmt = $pdo->prepare("INSERT INTO schools (name,email,phone,password_hash,plan,status,logo) VALUES (?,?,?,?, 'basic','pending',?)"); $stmt->execute([$name,$email,$phone,$password_hash,$logo]); return $pdo->lastInsertId(); }
function updateSchoolProfile($school_id,$data){ global $pdo; $stmt = $pdo->prepare("UPDATE schools SET name=?, phone=?, ifu=?, adresse=?, email=?, logo=? WHERE id = ?"); return $stmt->execute([$data['name'],$data['phone'],$data['ifu'],$data['adresse'],$data['email'],$data['logo'],$school_id]); }
function setSchoolStatus($id,$status){ global $pdo; $stmt = $pdo->prepare("UPDATE schools SET status = ? WHERE id = ?"); return $stmt->execute([$status,$id]); }
function getAllSchools(){ global $pdo; $stmt = $pdo->query("SELECT * FROM schools ORDER BY created_at DESC"); return $stmt->fetchAll(); }

// --- Candidates & payments ---
function addCandidate($school_id,$data){ global $pdo; $stmt = $pdo->prepare("INSERT INTO candidates (school_id,firstname,lastname,phone,type_permis,total_fee) VALUES (?,?,?,?,?,?)"); $stmt->execute([$school_id,$data['firstname'],$data['lastname'],$data['phone'],$data['type_permis'],$data['total_fee']]); return $pdo->lastInsertId(); }
function updateCandidate($id,$data){ global $pdo; $stmt = $pdo->prepare("UPDATE candidates SET firstname=?,lastname=?,phone=?,type_permis=?,total_fee=? WHERE id = ?"); return $stmt->execute([$data['firstname'],$data['lastname'],$data['phone'],$data['type_permis'],$data['total_fee'],$id]); }
function deleteCandidate($id){ global $pdo; $stmt = $pdo->prepare("DELETE FROM candidates WHERE id = ?"); return $stmt->execute([$id]); }
function getCandidatesBySchool($school_id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM candidates WHERE school_id = ? ORDER BY created_at DESC"); $stmt->execute([$school_id]); return $stmt->fetchAll(); }
function getCandidate($id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM candidates WHERE id = ?"); $stmt->execute([$id]); return $stmt->fetch(); }

function addPayment($school_id,$candidate_id,$amount,$pay_date,$method,$note){ global $pdo; $stmt = $pdo->prepare("INSERT INTO payments (school_id,candidate_id,amount,pay_date,method,note) VALUES (?,?,?,?,?,?)"); $stmt->execute([$school_id,$candidate_id,$amount,$pay_date,$method,$note]); return $pdo->lastInsertId(); }
function getPaymentsByCandidate($candidate_id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM payments WHERE candidate_id = ? ORDER BY pay_date DESC"); $stmt->execute([$candidate_id]); return $stmt->fetchAll(); }
function getTotalPaidByCandidate($candidate_id){ global $pdo; $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) as total FROM payments WHERE candidate_id = ?"); $stmt->execute([$candidate_id]); $r = $stmt->fetch(); return (float)$r['total']; }

function invoiceNumber($school_id){ global $pdo; $year = date('Y'); $stmt = $pdo->prepare("SELECT COUNT(*) as c FROM payments WHERE school_id = ?"); $stmt->execute([$school_id]); $r = $stmt->fetch(); $count = (int)$r['c'] + 1; return sprintf('FAC-%s-%d-%04d', $year, $school_id, $count); }
?>