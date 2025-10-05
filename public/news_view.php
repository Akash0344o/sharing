<?php
// public/news_view.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) die("Article not specified.");
$stmt = $pdo->prepare("SELECT n.*, u.email AS author FROM news n LEFT JOIN users u ON n.author_id = u.id WHERE n.slug = ? LIMIT 1");
$stmt->execute([$slug]);
$n = $stmt->fetch();
if (!$n) die("Article not found.");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?=htmlspecialchars($n['title'])?></title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1><?=htmlspecialchars($n['title'])?></h1>
    <small>By <?=htmlspecialchars($n['author'] ?? 'Admin')?> on <?=htmlspecialchars($n['created_at'])?></small>
    <?php if ($n['image']): ?><img src="/assets/uploads/<?=htmlspecialchars($n['image'])?>" style="max-width:320px;display:block;margin:12px 0;"><?php endif; ?>
    <div><?=nl2br(htmlspecialchars($n['content']))?></div>
  </main>
</body>
</html>
