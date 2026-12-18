<?php
session_start();
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'wastewatch');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
const TRAVEL_COST_PER_KM = 0.25;   // used by the "AI pick" score

function db(): PDO {
  static $p;
  if (!$p) {
    $o=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
    if (getenv('DB_SSL')) $o[PDO::MYSQL_ATTR_SSL_CA]='/etc/ssl/certs/ca-certificates.crt';  // cloud MySQL needs TLS
    $p = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, $o);
  }
  return $p;
}
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n){ return '$'.number_format((float)$n, 2); }
function me(){
  if (empty($_SESSION['uid'])) return null;
  $s = db()->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$_SESSION['uid']]); return $s->fetch() ?: null;
}
function require_login(){ if (!me()) { header('Location: login.php'); exit; } }
function csrf(){ return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.csrf().'">'; }
function check_csrf(){ if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid request.'); } }
function flash($msg=null, $type='ok'){
  if ($msg !== null) { $_SESSION['flash'] = [$msg,$type]; return; }
  $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
  return $f ? '<div class="flash '.$f[1].'" role="status">'.e($f[0]).'</div>' : '';
}
function logo(){
  return '<a class="logo" href="index.php"><svg width="34" height="34" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="18" fill="none" stroke="#2e7d46" stroke-width="3" stroke-dasharray="70 14"/><circle cx="20" cy="20" r="18" fill="none" stroke="#1a6b7a" stroke-width="3" stroke-dasharray="20 94" stroke-dashoffset="-76"/><path d="M20 28c-6 0-8-5-8-9 5 0 8 2 8 9zm0 0c0-6 3-9 8-9 0 5-3 9-8 9z" fill="#2e7d46"/></svg><span>Waste<b>Watch</b></span></a>';
}
function head($title, $nav = 'app'){
  $u = me();
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' · WasteWatch</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css"></head><body><header class="top"><div class="wrap bar">'.logo().'<nav>';
  if ($u) echo '<a href="dashboard.php">My scrap</a><span class="who">'.e($u['full_name']).' · '.money($u['balance']).'</span><a href="logout.php">Log out</a>';
  else echo '<a href="index.php#how">How it works</a><a href="login.php">Log in</a><a class="btn dark sm" href="register.php">Create account</a>';
  echo '</nav></div></header><main>'.flash();
}
function foot(){ echo '</main><footer class="wrap foot"><b>WasteWatch</b><span>© 2026 WasteWatch · Sell scrap. Reduce waste.</span></footer></body></html>'; }
function art(){ // hero / auth illustration
  return '<svg viewBox="0 0 200 200" class="art" aria-hidden="true"><circle cx="100" cy="100" r="62" fill="#0c3d2b" stroke="#2a6b4d"/><circle cx="100" cy="100" r="30" fill="#dff0d0"/><path d="M60 80a45 45 0 0 1 75-18" fill="none" stroke="#bde896" stroke-width="9"/><path d="M140 85a45 45 0 0 1-22 55" fill="none" stroke="#56b4c4" stroke-width="9"/><path d="M82 138a45 45 0 0 1-23-38" fill="none" stroke="#4aa84a" stroke-width="9"/><text x="100" y="109" text-anchor="middle" font-size="28" font-weight="700" fill="#0c3d2b">$</text></svg>';
}
