<?php
require __DIR__ . '/_init.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$editing = $id > 0;

$post = [
  'cat' => 'განცხადება',
  'title' => '',
  'text' => '',
  'content' => '',
  'img' => '',
  'published_at' => date('Y-m-d'),
  'status' => 'published',
];

if($editing){
  $st = db()->prepare("SELECT * FROM posts WHERE id=:id LIMIT 1");
  $st->execute([':id'=>$id]);
  $row = $st->fetch();
  if(!$row){ http_response_code(404); exit('Not found'); }
  $post = array_merge($post, $row);
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  csrf_check();

  $cat  = trim((string)($_POST['cat'] ?? ''));
  $title= trim((string)($_POST['title'] ?? ''));
  $text = trim((string)($_POST['text'] ?? ''));
  $content = trim((string)($_POST['content'] ?? ''));
  $date = trim((string)($_POST['published_at'] ?? ''));
  $status = trim((string)($_POST['status'] ?? 'published'));

  if(!allowed_cat($cat)) $error = 'Invalid category';
  elseif($title === '' || mb_strlen($title) > 255) $error = 'Title required (max 255)';
  elseif($text === '') $error = 'Short text required';
  elseif($content === '') $error = 'Content required';
  elseif(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $error = 'Date must be YYYY-MM-DD';
  elseif(!in_array($status, ['draft','published'], true)) $error = 'Invalid status';

  $imgPath = null;
  try{
    if(!$error && !empty($_FILES['img'])){
      $uploaded = upload_image($_FILES['img']);
      if($uploaded) $imgPath = $uploaded;
    }
  }catch(Throwable $e){
    $error = $e->getMessage();
  }

  if(!$error){
    if($editing){
      $sql = "UPDATE posts SET cat=:cat,title=:title,text=:text,content=:content,published_at=:d,status=:st"
           . ($imgPath ? ", img=:img" : "")
           . " WHERE id=:id";
      $params = [
        ':cat'=>$cat, ':title'=>$title, ':text'=>$text, ':content'=>$content,
        ':d'=>$date, ':st'=>$status, ':id'=>$id
      ];
      if($imgPath) $params[':img'] = $imgPath;
      db()->prepare($sql)->execute($params);
    } else {
      $sql = "INSERT INTO posts (cat,title,text,content,img,published_at,status)
              VALUES (:cat,:title,:text,:content,:img,:d,:st)";
      db()->prepare($sql)->execute([
        ':cat'=>$cat, ':title'=>$title, ':text'=>$text, ':content'=>$content,
        ':img'=> $imgPath, ':d'=>$date, ':st'=>$status
      ]);
    }
    header('Location: index.php');
    exit;
  }

  $post = array_merge($post, [
    'cat'=>$cat,'title'=>$title,'text'=>$text,'content'=>$content,
    'published_at'=>$date,'status'=>$status
  ]);
  if($imgPath) $post['img'] = $imgPath;
}
?>
<!doctype html>
<html lang="ka">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $editing ? 'Edit' : 'Add' ?> Post</title>
  <style>
    body{margin:0;font-family:system-ui;background:#f6f7fb}
    .wrap{width:min(980px,94%);margin:22px auto}
    .panel{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 18px 44px rgba(15,23,42,.06);overflow:hidden}
    .pad{padding:14px}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    label{display:block;margin:10px 0 6px;font-weight:900}
    input,select,textarea{width:100%;padding:12px;border:1px solid #e5e7eb;border-radius:12px;font-size:14px}
    textarea{min-height:110px;resize:vertical}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;background:#fff;text-decoration:none;color:#0f172a;font-weight:900;cursor:pointer}
    .btn.dark{background:#0f172a;color:#fff;border-color:#0f172a}
    .err{color:#b91c1c;font-weight:900;margin-top:10px}
    .col{flex:1;min-width:240px}
    .imgPrev{margin-top:10px;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;max-width:420px}
    .imgPrev img{width:100%;display:block}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="row" style="justify-content:space-between;align-items:center">
      <div>
        <h2 style="margin:0;font-weight:900"><?= $editing ? 'Edit post' : 'Add post' ?></h2>
        <div style="color:#64748b">Short text is for cards; content is inside single page</div>
      </div>
      <div class="row">
        <a class="btn" href="index.php">← Back</a>
      </div>
    </div>

    <div class="panel" style="margin-top:14px">
      <form class="pad" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">

        <div class="row">
          <div class="col">
            <label>Category</label>
            <select name="cat" required>
              <?php foreach(["განცხადება","ღონისძიება","ორგანიზაცია","ტრენინგი"] as $c): ?>
                <option value="<?=h($c)?>" <?= $post['cat']===$c?'selected':''?>><?=h($c)?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col">
            <label>Date</label>
            <input name="published_at" value="<?=h($post['published_at'])?>" placeholder="YYYY-MM-DD" required>
          </div>

          <div class="col">
            <label>Status</label>
            <select name="status" required>
              <option value="published" <?= $post['status']==='published'?'selected':''?>>published</option>
              <option value="draft" <?= $post['status']==='draft'?'selected':''?>>draft</option>
            </select>
          </div>
        </div>

        <label>Title</label>
        <input name="title" value="<?=h($post['title'])?>" required maxlength="255">

        <label>Short text (for cards)</label>
        <textarea name="text" required><?=h($post['text'])?></textarea>

        <label>Full content (inside news-single)</label>
        <textarea name="content" style="min-height:220px" required><?=h($post['content'])?></textarea>

        <label>Image (JPG/PNG/WEBP)</label>
        <input type="file" name="img" accept="image/jpeg,image/png,image/webp">

        <?php if(!empty($post['img'])): ?>
          <div class="imgPrev"><img src="../<?=h($post['img'])?>" alt=""></div>
        <?php endif; ?>

        <?php if($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>

        <div class="row" style="margin-top:12px">
          <button class="btn dark" type="submit">Save</button>
          <a class="btn" href="index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
