<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??''; $stmt=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1'); $stmt->execute([$email]); $user=$stmt->fetch(); if($user && password_verify($password,$user['password'])) { session_regenerate_id(true); unset($user['password']); $_SESSION['user']=$user; redirect('dashboard.php'); } set_flash('error','Incorrect email or password.'); }
$pageTitle='Log in'; require __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-card"><h1>Welcome back</h1><p class="muted">Log in to manage your stories and comments.</p><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required></div><button class="btn">Log in</button></form><p class="muted">New to BlogSpace? <a href="<?= BASE_URL ?>/register.php">Create an account</a></p></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
