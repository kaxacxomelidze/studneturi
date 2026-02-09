<?php
require __DIR__ . '/_init.php';

$config = require __DIR__ . '/../config/config.php';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  csrf_check();
  $u = trim((string)($_POST['username'] ?? ''));
  $p = (string)($_POST['password'] ?? '');

  if($u === $config['admin_user'] && password_verify($p, $config['admin_pass_hash'])){
    $_SESSION['admin_logged_in'] = 1;
    header('Location: index.php');
    exit;
  }
  $error = 'Wrong username or password';
}
?>
<!doctype html>
<html lang="ka">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <style>
    body{margin:0;font-family:system-ui;background:#f6f7fb;display:grid;place-items:center;min-height:100vh}
    .box{width:min(460px,92%);background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 18px 44px rgba(15,23,42,.08);padding:18px}
    label{display:block;margin:10px 0 6px;font-weight:800}
    input{width:100%;padding:12px 12px;border:1px solid #e5e7eb;border-radius:12px;font-size:14px}
    button{margin-top:12px;width:100%;padding:12px;border-radius:12px;border:1px solid #e5e7eb;background:#0f172a;color:#fff;font-weight:900;cursor:pointer}
    .err{color:#b91c1c;font-weight:800;margin-top:10px}
  </style>
</head>
<body>
  <form class="box" method="post">
    <h2 style="margin:0 0 10px;font-weight:900">Admin Panel</h2>
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <label>Username</label>
    <input name="username" autocomplete="username" required>
    <label>Password</label>
    <input name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Login</button>
    <?php if($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>
  </form>
</body>
</html>
