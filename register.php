<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { verify_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
  if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) { set_flash('error','Enter a name, valid email, and password with at least 8 characters.'); }
  else { $check=$pdo->prepare('SELECT id FROM users WHERE email=?'); $check->execute([$email]); if($check->fetch()) set_flash('error','That email address is already registered.'); else { $stmt=$pdo->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)'); $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); $_SESSION['user']=['id'=>(int)$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'user']; session_regenerate_id(true); set_flash('success','Your account is ready. Welcome!'); redirect('dashboard.php'); } }
}
$pageTitle='Create account'; require __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-card"><h1>Create your account</h1><p class="muted">Join the community and publish your first story.</p><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label for="name">Your name</label><input id="name" name="name" maxlength="100" required value="<?= e($_POST['name']??'') ?>"></div><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" required><small>Use at least 8 characters.</small></div><button class="btn">Create account</button></form><p class="muted">Already registered? <a href="<?= BASE_URL ?>/login.php">Log in</a></p></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
