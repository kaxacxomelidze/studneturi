<?php
require __DIR__ . '/_init.php';
require_login();

$q = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));

$sql = "SELECT * FROM posts WHERE 1=1";
$params = [];

if($q !== ''){
  $sql .= " AND (title LIKE :q OR text LIKE :q OR content LIKE :q)";
  $params[':q'] = "%$q%";
}
if($cat !== ''){
  $sql .= " AND cat = :cat";
  $params[':cat'] = $cat;
}
if($status !== ''){
  $sql .= " AND status = :st";
  $params[':st'] = $status;
}

$sql .= " ORDER BY published_at DESC, id DESC LIMIT 200";
$st = db()->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();
?>
<!doctype html>
<html lang="ka">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — Posts</title>
  <style>
    body{margin:0;font-family:system-ui;background:#f6f7fb}
    .wrap{width:min(1200px,94%);margin:22px auto}
    .top{display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap}
    a.btn, button.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;background:#fff;text-decoration:none;color:#0f172a;font-weight:900;cursor:pointer}
    a.btn.dark, button.btn.dark{background:#0f172a;color:#fff;border-color:#0f172a}
    .panel{margin-top:14px;background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 18px 44px rgba(15,23,42,.06);overflow:hidden}
    .pad{padding:14px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:12px;border-bottom:1px solid #eef2f7;text-align:left;font-size:14px;vertical-align:top}
    th{background:#fbfdff;font-weight:900}
    .muted{color:#64748b}
    .pill{display:inline-flex;padding:4px 10px;border-radius:999px;border:1px solid #e5e7eb;background:#f8fafc;font-weight:900;font-size:12px}
    .row{display:flex;gap:10px;flex-wrap:wrap}
    input,select{padding:10px 12px;border:1px solid #e5e7eb;border-radius:12px}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div>
        <h2 style="margin:0;font-weight:900">Posts</h2>
        <div class="muted">Manage news for SPG Portal</div>
      </div>
      <div class="row">
        <a class="btn dark" href="post_edit.php">+ Add post</a>
        <a class="btn" href="logout.php">Logout</a>
      </div>
    </div>

    <div class="panel">
      <div class="pad">
        <form class="row" method="get" style="align-items:center">
          <input name="q" placeholder="Search..." value="<?=h($q)?>">
          <select name="cat">
            <option value="">All categories</option>
            <?php foreach(["განცხადება","ღონისძიება","ორგანიზაცია","ტრენინგი"] as $c): ?>
              <option value="<?=h($c)?>" <?= $cat===$c?'selected':''?>><?=h($c)?></option>
            <?php endforeach; ?>
          </select>
          <select name="status">
            <option value="">All status</option>
            <option value="published" <?= $status==='published'?'selected':''?>>published</option>
            <option value="draft" <?= $status==='draft'?'selected':''?>>draft</option>
          </select>
          <button class="btn" type="submit">Filter</button>
          <a class="btn" href="index.php">Reset</a>
        </form>
      </div>

      <div style="overflow:auto">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Category</th>
              <th>Date</th>
              <th>Status</th>
              <th style="width:180px">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <td class="muted"><?=h($r['id'])?></td>
                <td>
                  <div style="font-weight:900"><?=h($r['title'])?></div>
                  <div class="muted"><?=h(mb_strimwidth($r['text'],0,120,'...','UTF-8'))?></div>
                </td>
                <td><span class="pill"><?=h($r['cat'])?></span></td>
                <td class="muted"><?=h($r['published_at'])?></td>
                <td><?=h($r['status'])?></td>
                <td class="row">
                  <a class="btn" href="post_edit.php?id=<?=h($r['id'])?>">Edit</a>
                  <a class="btn" href="post_delete.php?id=<?=h($r['id'])?>&csrf=<?=h(csrf_token())?>"
                     onclick="return confirm('Delete this post?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if(!$rows): ?>
              <tr><td colspan="6" class="muted">No posts found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
