<?php require 'config.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  $name=trim($_POST['full_name']??''); $email=strtolower(trim($_POST['email']??'')); $pw=$_POST['password']??'';
  if ($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) $err='Enter your name and a valid email address.';
  elseif (strlen($pw)<8) $err='Use at least 8 characters for your password.';
  else {
    $s=db()->prepare('SELECT 1 FROM users WHERE email=?'); $s->execute([$email]);
    if ($s->fetch()) $err='An account with this email already exists. Try logging in.';
    else {
      db()->prepare('INSERT INTO users (full_name,email,password_hash) VALUES (?,?,?)')->execute([$name,$email,password_hash($pw,PASSWORD_DEFAULT)]);
      session_regenerate_id(true); $_SESSION['uid']=(int)db()->lastInsertId();
      flash('Welcome to WasteWatch! Add your first scrap listing.'); header('Location: dashboard.php'); exit;
    }
  }
}
head('Create account'); ?>
<div class="auth"><aside><div><span class="chip" style="background:#1f5a41;color:var(--lime)">Turn scrap into cash</span><h1>Give scrap a <span>second life.</span></h1><p>Find junkyards that buy your materials, compare their rates, and see what your scrap could earn.</p></div><div class="panel"><?= art() ?></div></aside>
<form method="post"><span class="eyebrow">Create account</span><h2>Create your account</h2>
<?php if($err) echo '<div class="flash err">'.e($err).'</div>'; ?>
<?= csrf_field() ?>
<label for="n">Full name</label><input id="n" name="full_name" placeholder="e.g. Alex Rivera" value="<?= e($_POST['full_name']??'') ?>" required>
<label for="e">Email address</label><input id="e" type="email" name="email" placeholder="you@example.com" value="<?= e($_POST['email']??'') ?>" required>
<label for="p">Password</label><input id="p" type="password" name="password" placeholder="Create a password" minlength="8" required><p class="hint">Use at least 8 characters.</p>
<button class="btn dark block">Create account →</button><p class="hint" style="text-align:center">Already have an account? <a href="login.php">Log in</a></p></form></div>
<?php foot();
