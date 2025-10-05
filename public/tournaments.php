<?php
// public/tournaments.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$list = $pdo->query("SELECT id, title, slug, description, start_date FROM tournaments ORDER BY start_date DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Tournaments</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Tournaments</h1>
    <ul>
      <?php foreach ($list as $t): ?>
        <li><a href="/tournament.php?slug=<?=urlencode($t['slug'])?>"><?=htmlspecialchars($t['title'])?></a> — <?=htmlspecialchars($t['start_date'])?></li>
      <?php endforeach; ?>
    </ul>
  </main>
</body>
</html>
