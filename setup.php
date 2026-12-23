<?php
// Run once after importing database.sql, then DELETE this file for security.
require_once __DIR__ . '/includes/functions.php';
$email='admin@blog.local'; $password='Admin@12345';
$stmt=$pdo->prepare('SELECT id FROM users WHERE email=?');$stmt->execute([$email]);
if(!$stmt->fetch()){$stmt=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");$stmt->execute(['Blog Administrator',$email,password_hash($password,PASSWORD_DEFAULT)]);$message='Admin account created successfully.';}else{$message='The admin account already exists; no changes were made.';}
$pageTitle='Initial setup';require __DIR__.'/includes/header.php';?>
<div class="auth-wrap"><div class="auth-card"><h1>Initial setup</h1><p><?=e($message)?></p><p><strong>Admin email:</strong> <?=e($email)?><br><strong>Temporary password:</strong> <?=e($password)?></p><p class="muted">Sign in, change the password by registering a replacement admin if needed, and immediately delete <code>setup.php</code> from your project folder.</p><a class="btn" href="<?=BASE_URL?>/login.php">Go to login</a></div></div>
<?php require __DIR__.'/includes/footer.php';?>
