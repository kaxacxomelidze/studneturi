<?php
// /admin/_init.php
declare(strict_types=1);
session_start();

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;

  $cfg = (require __DIR__ . '/../config/config.php')['db'];
  $pdo = new PDO($cfg['dsn'], $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}

function is_logged_in(): bool {
  return !empty($_SESSION['admin_logged_in']);
}

function require_login(): void {
  if(!is_logged_in()){
    header('Location: login.php');
    exit;
  }
}

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}

function csrf_check(): void {
  $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
  if(!$ok){
    http_response_code(403);
    exit('CSRF blocked');
  }
}

function allowed_cat(string $cat): bool {
  return in_array($cat, ["განცხადება","ღონისძიება","ორგანიზაცია","ტრენინგი"], true);
}

function tag_class($cat){
  return match($cat){
    "განცხადება" => "tagBlue",
    "ღონისძიება" => "tagCyan",
    "ორგანიზაცია" => "tagSlate",
    "ტრენინგი" => "tagIndigo",
    default => "tagSlate"
  };
}

function upload_image(array $file): ?string {
  $config = require __DIR__ . '/../config/config.php';
  if(empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
  if($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload error');

  $max = 6 * 1024 * 1024; // 6MB
  if($file['size'] > $max) throw new RuntimeException('File too large');

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime  = $finfo->file($file['tmp_name']);
  $ext = match($mime){
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    default => null
  };
  if(!$ext) throw new RuntimeException('Only JPG/PNG/WEBP allowed');

  if(!is_dir($config['upload_dir'])) @mkdir($config['upload_dir'], 0775, true);

  $name = 'news-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
  $dest = rtrim($config['upload_dir'], '/').'/'.$name;

  if(!move_uploaded_file($file['tmp_name'], $dest)) throw new RuntimeException('Cannot move file');

  return rtrim($config['upload_url'], '/').'/'.$name;
}
