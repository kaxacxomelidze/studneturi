<?php
$pageTitle = "SPG Portal — სიახლე";
include __DIR__ . "/header.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$config = require __DIR__ . "/config/config.php";
$pdo = new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM posts WHERE id=:id AND status='published' LIMIT 1");
$st->execute([':id'=>$id]);
$p = $st->fetch();

if(!$p){
  http_response_code(404);
  echo "<main style='padding:40px 0'><div class='wrap'><h2>Not found</h2></div></main>";
  include __DIR__ . "/footer.php";
  exit;
}
?>
<style>
  .wrap{width:min(1000px,94%);margin:0 auto}
  main{padding:14px 0 70px}
  .panel{background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:0 18px 44px rgba(15,23,42,.06);overflow:hidden}
  .pad{padding:18px}
  .heroImg{height:360px;background:#f1f5f9}
  .heroImg img{width:100%;height:100%;object-fit:cover;display:block}
  .meta{display:flex;gap:10px;flex-wrap:wrap;color:#64748b;font-size:13px}
  .title{margin:10px 0 0;font-weight:900;font-size:28px;line-height:1.2}
  .content{margin-top:14px;color:#0f172a;font-size:15.5px;line-height:1.9}
  .back{display:inline-flex;margin-top:16px;text-decoration:none;font-weight:900;border:1px solid var(--line);padding:10px 12px;border-radius:14px;color:var(--text)}
  .lead{color:#64748b;font-size:14.5px;line-height:1.8;margin-top:10px}
</style>

<main>
  <div class="wrap">
    <div class="panel">
      <?php if(!empty($p['img'])): ?>
        <div class="heroImg"><img src="<?=h($p['img'])?>" alt="<?=h($p['title'])?>"></div>
      <?php endif; ?>

      <div class="pad">
        <div class="meta">
          <span><b><?=h($p['cat'])?></b></span>
          <span><?=h($p['published_at'])?></span>
        </div>
        <h1 class="title"><?=h($p['title'])?></h1>
        <p class="lead"><?=h($p['text'])?></p>

        <div class="content">
          <?= nl2br(h($p['content'])) ?>
        </div>

        <a class="back" href="news.php">← სიახლეებში დაბრუნება</a>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . "/footer.php"; ?>
