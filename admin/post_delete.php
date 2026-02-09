<?php
require __DIR__ . '/_init.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$csrf = (string)($_GET['csrf'] ?? '');

if(!$id || !hash_equals(csrf_token(), $csrf)){
  http_response_code(403);
  exit('Forbidden');
}

db()->prepare("DELETE FROM posts WHERE id=:id")->execute([':id'=>$id]);
header('Location: index.php');
exit;
