<?php
// public/tournament.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) die("Tournament not specified.");
$stmt = $pdo->prepare("SELECT * FROM tournaments WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$t = $stmt->fetch();
if (!$t) die("Tournament not found.");

// fetch fixtures for tournament
$fixtures = $pdo->prepare("SELECT f.*, ch.club_name as home_name, ca.club_name as away_name FROM fixtures f JOIN clubs ch ON f.home_club_id = ch.id JOIN clubs ca ON f.away_club_id = ca.id WHERE f.tournament_id = ? ORDER BY f.date ASC");
$fixtures->execute([$t['id']]);
$fixtures = $fixtures->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?=htmlspecialchars($t['title'])?></title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1><?=htmlspecialchars($t['title'])?></h1>
    <p><?=nl2br(htmlspecialchars($t['description']))?></p>

    <h2>Fixtures</h2>
    <?php if (!$fixtures): ?>
      <p>No fixtures yet.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>Date</th><th>Fixture</th><th>Score</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($fixtures as $f): ?>
            <tr>
              <td><?=htmlspecialchars($f['date'])?></td>
              <td><?=htmlspecialchars($f['home_name'])?> vs <?=htmlspecialchars($f['away_name'])?></td>
              <td><?=is_null($f['home_score']) ? '-' : intval($f['home_score'])?> - <?=is_null($f['away_score']) ? '-' : intval($f['away_score'])?></td>
              <td><?=htmlspecialchars($f['status'])?> <?= $f['approved_by_admin'] ? '(approved)' : '' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <p><a href="/tournaments.php">Back to all tournaments</a></p>
  </main>
</body>
</html>
