<?php
// public/news.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$items = $pdo->query("SELECT id, title, slug, SUBSTRING(content,1,300) AS excerpt, image, created_at FROM news ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>News - Bengal PES Federation</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>News</h1>
    <?php foreach ($items as $it): ?>
      <article class="card">
        <?php if ($it['image']): ?><img src="/assets/uploads/<?=htmlspecialchars($it['image'])?>" style="max-height:120px;"><?php endif; ?>
        <h3><a href="/news_view.php?slug=<?=urlencode($it['slug'])?>"><?=htmlspecialchars($it['title'])?></a></h3>
        <p><?=htmlspecialchars($it['excerpt'])?>...</p>
        <small>Published <?=htmlspecialchars($it['created_at'])?></small>
      </article>
    <?php endforeach; ?>
  </main>
</body>
</html>
