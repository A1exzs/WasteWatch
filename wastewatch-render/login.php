<?php require 'config.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $s=db()->prepare('SELECT * FROM users WHERE email=?'); $s->execute([strtolower(trim($_POST['email']??''))]); $u=$s->fetch();
  if ($u && password_verify($_POST['password']??'',$u['password_hash'])) { session_regenerate_id(true); $_SESSION['uid']=$u['id']; header('Location: dashboard.php'); exit; }
  $err='Email or password is incorrect.';
}
head('Log in'); ?>
<div class="auth"><aside><div><span class="chip" style="background:#1f5a41;color:var(--lime)">Find a buyer</span><h1>Find the <span>right buyer.</span></h1><p>Log in to compare nearby junkyards and find a buyer for your scrap.</p></div><div class="panel"><?= art() ?></div></aside>
<form method="post"><span class="eyebrow">Log in</span><h2>Welcome back</h2>
<?php if($err) echo '<div class="flash err">'.e($err).'</div>'; ?>
<?= csrf_field() ?>
<label for="e">Email address</label><input id="e" type="email" name="email" placeholder="you@example.com" required>
<label for="p">Password</label><input id="p" type="password" name="password" placeholder="Enter your password" required>
<br><button class="btn dark block">Log in →</button><p class="hint" style="text-align:center">New to WasteWatch? <a href="register.php">Create an account</a></p></form></div>
<?php foot();
